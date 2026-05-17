<?php

namespace App\Providers;

use App\Services\LanService;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\URL;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        $this->app->singleton(LanService::class, function () {
            return new LanService();
        });

        // When running inside NativePHP, redirect SQLite to AppData
        $this->configureNativePHPDatabase();
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        // Auto-migrate database on first launch (NativePHP)
        $this->autoMigrateIfNeeded();

        // Dynamically set the APP_URL to the local IP for LAN mode
        // BUT skip this when running inside NativePHP (Electron uses its own internal port)
        if (config('lan.is_server') && !$this->isRunningInNativePHP()) {
            $lanService = app(LanService::class);
            $localIp = $lanService->getLocalIp();
            $port = config('lan.port', 8000);

            if ($localIp) {
                $url = "http://{$localIp}:{$port}";
                config(['app.url' => $url]);
                URL::forceRootUrl($url);
            }
        }
    }

    /**
     * Configure the SQLite database path for NativePHP desktop mode.
     * When running as a packaged app, the database must be stored in
     * the user's AppData directory (writable), not inside the app bundle.
     */
    protected function configureNativePHPDatabase(): void
    {
        // Detect NativePHP environment
        if (!$this->isRunningInNativePHP()) {
            return;
        }

        // Only configure for SQLite
        if (config('database.default') !== 'sqlite') {
            return;
        }

        $appDataPath = $this->getNativePHPDataPath();
        $dbDir = $appDataPath . DIRECTORY_SEPARATOR . 'database';
        $dbPath = $dbDir . DIRECTORY_SEPARATOR . 'database.sqlite';

        // Create directory if it doesn't exist
        if (!is_dir($dbDir)) {
            mkdir($dbDir, 0755, true);
        }

        // Create empty database file if it doesn't exist
        if (!file_exists($dbPath)) {
            touch($dbPath);
        }

        // Override the database path in config
        config(['database.connections.sqlite.database' => $dbPath]);
    }

    /**
     * Automatically run migrations if the database is empty (first launch).
     */
    protected function autoMigrateIfNeeded(): void
    {
        if (!$this->isRunningInNativePHP()) {
            return;
        }

        if (config('database.default') !== 'sqlite') {
            return;
        }

        try {
            $dbPath = config('database.connections.sqlite.database');

            // If database file is empty (0 bytes), run migrations
            if ($dbPath && file_exists($dbPath) && filesize($dbPath) === 0) {
                Artisan::call('migrate', ['--force' => true, '--no-interaction' => true]);
            }
        } catch (\Exception $e) {
            // Log silently — don't crash the app
            logger()->error('Auto-migration failed: ' . $e->getMessage());
        }
    }

    /**
     * Detect if we are running inside a NativePHP packaged app.
     */
    protected function isRunningInNativePHP(): bool
    {
        return env('NATIVEPHP_RUNNING', false)
            || !empty(env('NATIVEPHP_STORAGE_PATH'))
            || str_contains(base_path(), 'app.asar');
    }

    /**
     * Get the NativePHP data path (AppData on Windows).
     */
    protected function getNativePHPDataPath(): string
    {
        // NativePHP sets this environment variable
        if ($path = env('NATIVEPHP_STORAGE_PATH')) {
            return $path;
        }

        // Fallback: use AppData/Roaming/EasyClinique
        $appName = config('app.name', 'EasyClinique');

        if (PHP_OS_FAMILY === 'Windows') {
            return getenv('APPDATA') . DIRECTORY_SEPARATOR . $appName;
        }

        // macOS / Linux fallback
        return getenv('HOME') . DIRECTORY_SEPARATOR . '.config' . DIRECTORY_SEPARATOR . $appName;
    }
}

