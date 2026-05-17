<?php

namespace App\Services;

/**
 * Handles local area network detection and configuration
 * for the medical cabinet deployment.
 */
class LanService
{
    /**
     * Detect the local IP address of this machine.
     */
    public function getLocalIp(): ?string
    {
        // Windows-specific: parse ipconfig
        if (PHP_OS_FAMILY === 'Windows') {
            $output = shell_exec('ipconfig');
            if ($output && preg_match_all('/IPv4[^:]*:\s*(\d+\.\d+\.\d+\.\d+)/', $output, $matches)) {
                foreach ($matches[1] as $ip) {
                    if ($this->isPrivateIp($ip) && $ip !== '127.0.0.1') {
                        return $ip;
                    }
                }
            }
        }

        // Linux/Mac fallback
        $output = shell_exec("hostname -I 2>/dev/null || ifconfig 2>/dev/null");
        if ($output && preg_match('/(\d+\.\d+\.\d+\.\d+)/', $output, $match)) {
            if ($this->isPrivateIp($match[1])) {
                return $match[1];
            }
        }

        // PHP built-in fallback
        $hostname = gethostname();
        if ($hostname) {
            $ip = gethostbyname($hostname);
            if ($ip !== $hostname && $this->isPrivateIp($ip)) {
                return $ip;
            }
        }

        return null;
    }

    /**
     * Check if an IP belongs to a private/local network.
     */
    public function isPrivateIp(string $ip): bool
    {
        return filter_var(
            $ip,
            FILTER_VALIDATE_IP,
            FILTER_FLAG_NO_RES_RANGE
        ) !== false && (
            str_starts_with($ip, '192.168.') ||
            str_starts_with($ip, '10.') ||
            preg_match('/^172\.(1[6-9]|2[0-9]|3[0-1])\./', $ip)
        );
    }

    /**
     * Get the server URL for client PCs to connect to.
     */
    public function getServerUrl(): string
    {
        $mode = config('lan.is_server') ? 'server' : 'client';

        if ($mode === 'server') {
            $ip = $this->getLocalIp() ?? '127.0.0.1';
        } else {
            $ip = config('lan.server_ip');
            if (empty($ip)) {
                $ip = $this->discoverServer();
            }
        }

        $port = config('lan.port', 8000);
        return "http://{$ip}:{$port}";
    }

    /**
     * Try to discover the server on the local network via broadcast.
     */
    public function discoverServer(): ?string
    {
        $discoveryPort = config('lan.discovery_port', 9876);

        // Create a UDP socket and listen for broadcast
        $socket = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (!$socket) {
            return null;
        }

        // Send discovery broadcast
        @socket_set_option($socket, SOL_SOCKET, SO_BROADCAST, 1);
        @socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 3, 'usec' => 0]);

        $message = json_encode([
            'type' => 'easyclinique_discovery',
            'action' => 'search',
        ]);

        @socket_sendto($socket, $message, strlen($message), 0, '255.255.255.255', $discoveryPort);

        // Wait for response
        $buffer = '';
        $from = '';
        $port = 0;

        $result = @socket_recvfrom($socket, $buffer, 1024, 0, $from, $port);
        @socket_close($socket);

        if ($result !== false && !empty($buffer)) {
            $response = json_decode($buffer, true);
            if (isset($response['type']) && $response['type'] === 'easyclinique_server') {
                return $response['ip'] ?? $from;
            }
        }

        return null;
    }

    /**
     * Start listening for discovery broadcasts (server mode only).
     */
    public function startDiscoveryListener(): void
    {
        if (!config('lan.is_server')) {
            return;
        }

        $discoveryPort = config('lan.discovery_port', 9876);
        $localIp = $this->getLocalIp();
        $serverPort = config('lan.port', 8000);

        $socket = @socket_create(AF_INET, SOCK_DGRAM, SOL_UDP);
        if (!$socket) {
            return;
        }

        @socket_set_option($socket, SOL_SOCKET, SO_REUSEADDR, 1);
        @socket_bind($socket, '0.0.0.0', $discoveryPort);
        @socket_set_option($socket, SOL_SOCKET, SO_RCVTIMEO, ['sec' => 1, 'usec' => 0]);

        // Non-blocking loop handled by a background process
        while (true) {
            $buffer = '';
            $from = '';
            $port = 0;

            $result = @socket_recvfrom($socket, $buffer, 1024, 0, $from, $port);

            if ($result !== false && !empty($buffer)) {
                $data = json_decode($buffer, true);
                if (isset($data['type']) && $data['type'] === 'easyclinique_discovery') {
                    $response = json_encode([
                        'type' => 'easyclinique_server',
                        'ip' => $localIp,
                        'port' => $serverPort,
                        'name' => config('app.name', 'EasyClinique'),
                    ]);

                    @socket_sendto($socket, $response, strlen($response), 0, $from, $port);
                }
            }

            // Prevent CPU spinning
            usleep(100000); // 100ms
        }
    }

    /**
     * Check if the server is reachable from this client.
     */
    public function isServerReachable(?string $ip = null): bool
    {
        $ip = $ip ?? config('lan.server_ip');
        $port = config('lan.port', 8000);

        if (empty($ip)) {
            return false;
        }

        $connection = @fsockopen($ip, $port, $errno, $errstr, 2);
        if ($connection) {
            fclose($connection);
            return true;
        }

        return false;
    }

    /**
     * Get network information for display in the admin panel.
     */
    public function getNetworkInfo(): array
    {
        $localIp = $this->getLocalIp();
        $port = config('lan.port', 8000);
        $isServer = config('lan.is_server');

        return [
            'local_ip' => $localIp,
            'port' => $port,
            'mode' => $isServer ? 'Serveur' : 'Client',
            'server_url' => $isServer ? "http://{$localIp}:{$port}" : config('lan.server_ip'),
            'is_reachable' => $isServer ? true : $this->isServerReachable(),
            'hostname' => gethostname(),
        ];
    }

    /**
     * Scan the local network for other EasyClinique instances.
     */
    public function scanNetwork(): array
    {
        $localIp = $this->getLocalIp();
        if (!$localIp) {
            return [];
        }

        // Determine subnet
        $parts = explode('.', $localIp);
        $subnet = "{$parts[0]}.{$parts[1]}.{$parts[2]}";
        $port = config('lan.port', 8000);
        $found = [];

        // Scan common IPs (1-254) with short timeout
        for ($i = 1; $i <= 254; $i++) {
            $ip = "{$subnet}.{$i}";
            if ($ip === $localIp) {
                continue;
            }

            $connection = @fsockopen($ip, $port, $errno, $errstr, 0.1);
            if ($connection) {
                fclose($connection);
                $found[] = $ip;
            }
        }

        return $found;
    }
}
