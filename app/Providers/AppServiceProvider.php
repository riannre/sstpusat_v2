<?php

namespace App\Providers;

use App\Services\MenuService;
use Illuminate\Support\Facades\View;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        // Satu instance per request agar tree menu cukup diambil sekali.
        $this->app->singleton(MenuService::class);
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        View::composer(['layouts.app', 'layouts.app_side'], function ($view) {

            $menuService = app(MenuService::class);

            $menus = $menuService->getTree();

            // Dashboard_pengajuan punya kategori menu sendiri.
            $kategori = request()->path() === 'Dashboard_pengajuan'
                ? 'PENGAJUAN'
                : ($menuService->canAccess(request()->path())['kategori_menu'] ?? 'ERP');

            session()->put('kategori_menu', $kategori);

            $view->with('menus', $menus);
            $view->with('search', $menuService->flattenMenu($menus));
        });
    }
}
