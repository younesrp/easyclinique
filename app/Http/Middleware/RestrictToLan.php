<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class RestrictToLan
{
    /**
     * Ensure requests only come from local network IPs.
     * This prevents access from the public internet.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Always allow in NativePHP desktop mode
        if (env('NATIVEPHP_RUNNING', false)
            || !empty(env('NATIVEPHP_STORAGE_PATH'))
            || str_contains(base_path(), 'app.asar')) {
            return $next($request);
        }

        $ip = $request->ip();

        // Always allow localhost
        if (in_array($ip, ['127.0.0.1', '::1'])) {
            return $next($request);
        }

        // Check against allowed private network ranges
        $allowedNetworks = config('lan.allowed_networks', [
            '192.168.0.0/16',
            '10.0.0.0/8',
            '172.16.0.0/12',
        ]);

        foreach ($allowedNetworks as $network) {
            if ($this->ipInCidr($ip, $network)) {
                return $next($request);
            }
        }

        abort(403, 'Accès refusé. Connexion autorisée uniquement depuis le réseau local du cabinet.');
    }

    /**
     * Check if an IP is within a CIDR range.
     */
    protected function ipInCidr(string $ip, string $cidr): bool
    {
        [$subnet, $bits] = explode('/', $cidr);

        $ip = ip2long($ip);
        $subnet = ip2long($subnet);
        $mask = -1 << (32 - (int) $bits);

        $subnet &= $mask;

        return ($ip & $mask) === $subnet;
    }
}
