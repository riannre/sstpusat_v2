<?php

namespace App\Services;

use Illuminate\Support\Collection;
use Illuminate\Support\Str;

class MenuService
{
    public function __construct(protected MyAPI $my_api) {}

    public function getTree(): array
    {
        $id_user = session()->get('user')['id'];
        // dd(session()->all());
        if (!session()->has('menu_raw')) {
            session()->put('menu_raw', $this->my_api->getAPI('/getMenu', ['id_user' => $id_user])->json()['data'] ?? []);
        }

        return $this->markActive($this->my_api->getAPI('/getMenu',['id_user' => $id_user])->json()['data']);
    }

    private function markActive(array $nodes): array
    {
        foreach ($nodes as &$node) {
            $node['children'] = $this->markActive($node['children'] ?? []);

            $node['active'] = $this->isLinkActive($node['link'] ?? null)
                || collect($node['children'])->contains('active', true);
        }
        unset($node);

        return $nodes;
    }

    private function isLinkActive(?string $link): bool
    {
        if (empty($link)) {
            return false;
        }

        $link = Str::lower(trim(parse_url($link, PHP_URL_PATH) ?? '', '/'));
        if ($link === '') {
            return false;
        }

        $current = Str::lower(trim(request()->path(), '/'));

        return $current === $link || Str::startsWith($current, $link . '/');
    }


    public function flattenMenu(array|Collection $menus, array $parents = []): Collection
    {
        return collect($menus)->flatMap(function ($menu) use ($parents) {
            $result = collect();

            // jejak path sampai menu ini
            $path = array_merge($parents, [$menu['nm_menu']]);

            // Ambil jika link tidak kosong
            if (!empty($menu['link'])) {
                $result->push([
                    'nm_menu'   => $menu['nm_menu'],
                    'link'      => $menu['link'],
                    'maintenance'   => $menu['maintenance'],
                    'full_path' => implode(' > ', $path),
                ]);
            }

            // Telusuri children, bawa jejak path
            if (!empty($menu['children'])) {
                $result = $result->concat($this->flattenMenu($menu['children'], $path));
            }

            return $result;
        })->values();
    }

    public function canAccess(string $link): ?array
    {
        $link_prev = trim(parse_url(url()->previous(), PHP_URL_PATH) ?? '', '/');

        $data = $this->getTree();

        $cek = $this->flattenMenu($this->getTree())
            ->first(fn ($m) => (trim($m['link'], '/') === $link || trim($m['link'], '/') === $link_prev));

        return $cek;

    }
}