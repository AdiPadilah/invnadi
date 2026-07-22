<nav class="navbar navbar-expand-lg navbar-light bg-white border-bottom">
    <div class="container">
        <!-- Logo -->
        <a class="navbar-brand" href="{{ route('dashboard') }}">
            <x-application-logo style="height: 32px; width:auto;" />
        </a>

        <!-- Toggler (hamburger) -->
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent"
            aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="{{ __('Toggle navigation') }}">
            <span class="navbar-toggler-icon"></span>
        </button>

        <!-- Menu -->
        <div class="collapse navbar-collapse" id="navbarSupportedContent">
            <!-- Left Side -->
            <ul class="navbar-nav me-auto">
                @php
                    $menus = [
                        ['route' => 'barang.index', 'name' => 'Barang'],
                        ['route' => 'kategori.index', 'name' => 'Kategori'],
                        ['route' => 'lokasi.index', 'name' => 'Lokasi'],
                        ['route' => 'user.index', 'name' => 'User'],
                        ['route' => 'stock-opname.index', 'name' => 'Stock Opname'],
                    ];
                    @endphp

                    <ul class="navbar-nav me-auto mb-2 mb-lg-0">
                        @foreach ($menus as $menu)
                            @if(in_array($menu['route'], ['user.index']) && !auth()->user()->hasRole('admin'))
                                @continue
                            @endif
                            <li class="nav-item">
                                <x-nav-link :href="route($menu['route'])" :active="request()->routeIs($menu['route'])">
                                    {{ $menu['name'] }}
                                </x-nav-link>
                            </li>
                        @endforeach
                        @role('admin')
                            <li class="nav-item">
                                <x-nav-link :href="route('activity-log.index')" :active="request()->routeIs('activity-log.index')">
                                    Activity Log
                                </x-nav-link>
                            </li>
                        @endrole
                    </ul>
            </ul>

            <!-- Right Side -->
            <ul class="navbar-nav ms-auto">
                <!-- Dropdown User -->
                <x-dropdown>
                    <x-slot name="trigger">
                        {{ Auth::user()->name }}
                    </x-slot>

                    <x-slot name="content">
                        <x-dropdown-link :href="route('profile.edit')">
                            {{ __('Profile') }}
                        </x-dropdown-link>

                        <!-- Logout -->
                        <form method="POST" action="{{ route('logout') }}">
                            @csrf
                            <x-dropdown-link :href="route('logout')"
                                onclick="event.preventDefault(); this.closest('form').submit();">
                                {{ __('Log Out') }}
                            </x-dropdown-link>
                        </form>
                    </x-slot>
                </x-dropdown>
            </ul>
        </div>
    </div>
</nav>
