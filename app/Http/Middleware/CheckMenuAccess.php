<?php

namespace App\Http\Middleware;

use App\Services\MenuService;
use Closure;
use Illuminate\Http\Request;

class CheckMenuAccess
{
    public function __construct(private MenuService $menuService) {}

    public function handle(Request $request, Closure $next)
    {
        
        $link = request()->path();

        if($request->ajax()) {
            $link = $request->headers->get('referer');
            $link = trim(parse_url($link, PHP_URL_PATH) ?? '', '/');
        }
        
        $menu = $this->menuService->canAccess($link);

        if (!$menu) {
           
            abort(403);
        }
        
        if ($menu['maintenance'] == 'Y') {
            abort(503);
        }

        return $next($request);
    }
}