<?php

namespace App\Console\Commands;

use App\Services\LanService;
use Illuminate\Console\Command;

class LanDiscoveryServer extends Command
{
    protected $signature = 'lan:discovery
        {--timeout=0 : Stop after N seconds (0 = run forever)}';

    protected $description = 'Start the LAN discovery listener so client PCs can find this server automatically';

    public function handle(LanService $lanService): int
    {
        if (!config('lan.is_server')) {
            $this->error('This command can only be run in server mode.');
            $this->info('Set EASYCLINIQUE_MODE=server in your .env file.');
            return self::FAILURE;
        }

        $localIp = $lanService->getLocalIp();
        $port = config('lan.port', 8000);
        $discoveryPort = config('lan.discovery_port', 9876);

        $this->info("🏥 EasyClinique LAN Discovery Server");
        $this->info("   IP: {$localIp}");
        $this->info("   Web Port: {$port}");
        $this->info("   Discovery Port: {$discoveryPort} (UDP)");
        $this->info("   Listening for client discovery requests...");
        $this->newLine();

        // Start listening (this blocks)
        $lanService->startDiscoveryListener();

        return self::SUCCESS;
    }
}
