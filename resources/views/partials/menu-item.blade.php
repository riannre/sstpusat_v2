@php
    $children    = $menu['children'] ?? [];
    $hasChildren = count($children) > 0;
    $isActive    = $menu['active'] ?? false;
@endphp

@if (!$menu['hide_menu'] && $menu['kategori_menu'] == session()->get('kategori_menu'))
    <li @class(['menu-item', 'active' => $isActive, 'open' => $isActive && $hasChildren])>
        <a href="{{ $hasChildren || empty($menu['link']) ? 'javascript:void(0);' : url($menu['link']) }}"
        @class(['menu-link', 'menu-toggle' => $hasChildren])>
            {{ $menu['nm_menu'] }}
        </a>

        @if ($hasChildren)
            <ul class="menu-sub">
                @foreach ($children as $child)
                    @include('partials.menu-item', ['menu' => $child])
                @endforeach
            </ul>
        @endif
    </li>
@endif