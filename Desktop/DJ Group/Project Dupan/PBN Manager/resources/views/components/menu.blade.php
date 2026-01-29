<div class="sidebar-wrapper">
    <nav class="mt-2">
        <ul class="nav sidebar-menu flex-column" data-lte-toggle="treeview" role="menu" data-accordion="false">
            @foreach ($menus as $menu)
                <li class="nav-item">
                    <a href="{{ route($menu->route) }}" class="nav-link {{ Route::currentRouteName() === $menu->route || request()->is($menu->name . '*') ? 'active' : '' }}">
                        <i class="nav-icon {{ $menu->icon }}"></i>
                        <p>{{ $menu->alias }}</p>
                    </a>
                </li>
            @endforeach
        </ul>

    </nav>
</div>
