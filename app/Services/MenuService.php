<?php

namespace App\Services;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Str;

class MenuService
{
    private const SESSION_KEY = 'menu_raw';

    /** @var array<int, array<string, mixed>>|null */
    private ?array $tree = null;

    public function __construct(protected MyAPI $my_api) {}

    /**
     * Menu tree milik user yang sedang login, sudah ditandai menu aktifnya.
     *
     * Hasil di-cache di session per user dan di-memoize per request sehingga
     * API /getMenu hanya dipanggil sekali.
     *
     * @return array<int, array<string, mixed>>
     */
    public function getTree(): array
    {
        if ($this->tree !== null) {
            return $this->tree;
        }

        $id_user = $this->userId();

        if ($id_user === null) {
            return $this->tree = [];
        }

        return $this->tree = $this->markActive($this->cachedMenu($id_user));
    }

    /**
     * Hapus cache menu. Dipanggil setelah hak akses menu user berubah.
     */
    public function clearCache(): void
    {
        $this->tree = null;

        session()->forget(self::SESSION_KEY);
    }

    private function userId(): ?string
    {
        $id_user = session()->get('user.id');

        if ($id_user === null || $id_user === '') {
            return null;
        }

        return (string) $id_user;
    }

    /**
     * Ambil menu dari session, atau dari API bila cache belum ada / milik user lain.
     *
     * @return array<int, array<string, mixed>>
     */
    private function cachedMenu(string $id_user): array
    {
        $cached = session()->get(self::SESSION_KEY);

        if (
            is_array($cached)
            && isset($cached['id_user'], $cached['data'])
            && (string) $cached['id_user'] === $id_user
            && is_array($cached['data'])
        ) {
            return $cached['data'];
        }

        $menu = $this->fetchMenu($id_user);

        // Jangan simpan cache bila API gagal, agar request berikutnya mencoba lagi.
        if ($menu === null) {
            return [];
        }

        session()->put(self::SESSION_KEY, [
            'id_user' => $id_user,
            'data' => $menu,
        ]);

        return $menu;
    }

    /**
     * @return array<int, array<string, mixed>>|null
     */
    private function fetchMenu(string $id_user): ?array
    {
        try {
            $response = $this->my_api->getAPI('/getMenu', ['id_user' => $id_user]);
        } catch (ConnectionException $e) {
            Log::warning('Gagal mengambil menu dari API.', [
                'id_user' => $id_user,
                'error' => $e->getMessage(),
            ]);

            return null;
        }

        if ($response->failed()) {
            Log::warning('API menu mengembalikan response gagal.', [
                'id_user' => $id_user,
                'status' => $response->status(),
            ]);

            return null;
        }

        $menu = $response->json('data');

        return is_array($menu) ? $menu : [];
    }

    /**
     * @param  array<int, array<string, mixed>>  $nodes
     * @return array<int, array<string, mixed>>
     */
    private function markActive(array $nodes): array
    {
        foreach ($nodes as &$node) {
            if (! is_array($node)) {
                continue;
            }

            $children = is_array($node['children'] ?? null) ? $node['children'] : [];

            $node['children'] = $this->markActive($children);

            $node['active'] = $this->isLinkActive($node['link'] ?? null)
                || collect($node['children'])->contains('active', true);
        }
        unset($node);

        return $nodes;
    }

    private function isLinkActive(?string $link): bool
    {
        $link = $this->normalizePath($link);

        if ($link === '') {
            return false;
        }

        $current = $this->normalizePath(request()->path());

        return $current === $link || Str::startsWith($current, $link.'/');
    }

    /**
     * Ratakan menu tree menjadi daftar menu yang punya link.
     *
     * @param  array<int, array<string, mixed>>|Collection  $menus
     * @return Collection<int, array<string, mixed>>
     */
    public function flattenMenu(array|Collection $menus, array $parents = []): Collection
    {
        return collect($menus)->flatMap(function ($menu) use ($parents) {
            if (! is_array($menu)) {
                return collect();
            }

            $name = $menu['nm_menu'] ?? '';
            $path = array_merge($parents, [$name]);
            $link = (string) ($menu['link'] ?? '');

            $result = collect();

            if (trim($link) !== '') {
                $result->push([
                    'nm_menu' => $name,
                    'link' => $link,
                    'maintenance' => $menu['maintenance'] ?? 'N',
                    'kategori_menu' => $menu['kategori_menu'] ?? null,
                    'full_path' => implode(' > ', $path),
                ]);
            }

            $children = is_array($menu['children'] ?? null) ? $menu['children'] : [];

            if ($children !== []) {
                $result = $result->concat($this->flattenMenu($children, $path));
            }

            return $result;
        })->values();
    }

    /**
     * Cari menu yang sesuai dengan link yang diakses.
     *
     * @return array<string, mixed>|null
     */
    public function canAccess(string $link): ?array
    {
        $link = $this->normalizePath($link);

        if ($link === '') {
            return null;
        }

        return $this->flattenMenu($this->getTree())
            ->first(fn (array $menu) => $this->normalizePath($menu['link'] ?? '') === $link);
    }

    private function normalizePath(?string $link): string
    {
        return Str::lower(trim((string) parse_url((string) $link, PHP_URL_PATH), '/'));
    }
}
