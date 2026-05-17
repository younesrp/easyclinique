<?php

namespace App\Http\Controllers;

use App\Services\LanService;
use Illuminate\Http\Request;

class LanController extends Controller
{
    public function __construct(
        protected LanService $lanService
    ) {}

    /**
     * Show the LAN network status page.
     */
    public function status()
    {
        $networkInfo = $this->lanService->getNetworkInfo();

        return view('lan.status', compact('networkInfo'));
    }

    /**
     * Show the LAN settings page.
     */
    public function settings()
    {
        $networkInfo = $this->lanService->getNetworkInfo();

        return view('lan.settings', compact('networkInfo'));
    }

    /**
     * API endpoint for polling — returns latest data timestamps
     * so clients know if there's new data to fetch.
     */
    public function heartbeat()
    {
        return response()->json([
            'status' => 'ok',
            'server_time' => now()->toISOString(),
            'app_name' => config('app.name'),
            'version' => config('nativephp.version', '1.0.0'),
        ]);
    }

    /**
     * API endpoint for real-time updates polling.
     * Returns data that changed since the given timestamp.
     */
    public function poll(Request $request)
    {
        $since = $request->input('since', now()->subMinutes(5)->toISOString());

        $updates = [
            'patients' => \App\Models\Patient::where('updated_at', '>', $since)->count(),
            'appointments' => \App\Models\Appointment::where('updated_at', '>', $since)->count(),
            'consultations' => \App\Models\Consultation::where('updated_at', '>', $since)->count(),
            'vital_signs' => \App\Models\VitalSign::where('updated_at', '>', $since)->count(),
        ];

        $hasUpdates = array_sum($updates) > 0;

        return response()->json([
            'has_updates' => $hasUpdates,
            'updates' => $updates,
            'server_time' => now()->toISOString(),
        ]);
    }

    /**
     * Test connection to a specific IP.
     */
    public function testConnection(Request $request)
    {
        $ip = $request->input('ip');
        $reachable = $this->lanService->isServerReachable($ip);

        return response()->json([
            'ip' => $ip,
            'reachable' => $reachable,
        ]);
    }

    /**
     * Discover servers on the local network.
     */
    public function discover()
    {
        $server = $this->lanService->discoverServer();

        return response()->json([
            'found' => !is_null($server),
            'server_ip' => $server,
        ]);
    }
}
