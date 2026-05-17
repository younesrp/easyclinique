<?php

namespace App\Providers;

use Native\Laravel\Facades\Window;
use Native\Laravel\Facades\MenuBar;
use Native\Laravel\Menu\Menu;
use App\Services\LanService;

class NativeAppServiceProvider
{
    /**
     * Executed once the native application has been booted.
     * Use this method to open windows, register global shortcuts, etc.
     */
    public function boot(): void
    {
        $mode = config('nativephp.mode', 'server');
        $title = config('nativephp.app_name', 'EasyClinique');

        if ($mode === 'server') {
            $title .= ' — Serveur';
        }

        Window::open('main')
            ->title($title)
            ->width(config('nativephp.width', 1400))
            ->height(config('nativephp.height', 900))
            ->minWidth(config('nativephp.min_width', 1024))
            ->minHeight(config('nativephp.min_height', 700))
            ->showDevTools(true);

        try {
            Menu::create()
                ->appMenu()
                ->submenu('Fichier', Menu::create()
                    ->link('/', 'Tableau de bord')
                    ->separator()
                    ->quit()
                )
                ->submenu('Réseau', Menu::create()
                    ->link('/lan/status', 'État du réseau')
                    ->link('/lan/settings', 'Paramètres LAN')
                )
                ->submenu('Aide', Menu::create()
                    ->link('/help', 'Guide d\'utilisation')
                    ->link('/about', 'À propos')
                )
                ->register();
        } catch (\Throwable $e) {
            // Menu non critique, on ignore si la version NativePHP ne supporte pas
            \Log::warning('NativePHP Menu: ' . $e->getMessage());
        }
    }
}
