<nav class="navbar navbar-expand-md navbar-app">
    <div class="container">
        <a class="navbar-brand fw-bold" href="{{ route('dashboard') }}">AppBancària</a>

        <button class="navbar-toggler border-light" type="button" data-bs-toggle="collapse" data-bs-target="#nav">
            <span class="navbar-toggler-icon"></span>
        </button>

        <div class="collapse navbar-collapse" id="nav">
            <ul class="navbar-nav me-auto">
                @auth
                    @if(Auth::user()->email === 'admin@admin.cat')
                        {{-- Menú admin --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}"
                                href="{{ route('admin.dashboard') }}">Dashboard</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.clients.*') ? 'active' : '' }}"
                                href="{{ route('admin.clients.index') }}">Clients</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.comptes.*') ? 'active' : '' }}"
                                href="{{ route('admin.comptes.index') }}">Comptes</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.tipus-comptes.*') ? 'active' : '' }}"
                                href="{{ route('admin.tipus-comptes.index') }}">Tipus</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('admin.bizums.*') ? 'active' : '' }}"
                                href="{{ route('admin.bizums.index') }}">Bizums</a>
                        </li>
                    @else
                        {{-- Menú client --}}
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('dashboard') ? 'active' : '' }}"
                                href="{{ route('dashboard') }}">Inici</a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link {{ request()->routeIs('bizum.*') ? 'active' : '' }}"
                                href="{{ route('bizum.index') }}">Bizum</a>
                        </li>
                    @endif
                @endauth
            </ul>

            <ul class="navbar-nav ms-auto">
                @auth
                    {{-- Dropdown amb nom d'usuari --}}
                    <x-dropdown>
                        <x-slot name="trigger">{{ Auth::user()->name }}</x-slot>
                        <x-slot name="content">
                            <x-dropdown-link :href="route('profile.edit')">Perfil</x-dropdown-link>
                            <form method="POST" action="{{ route('logout') }}">
                                @csrf
                                <x-dropdown-link :href="route('logout')"
                                    onclick="event.preventDefault(); this.closest('form').submit();">
                                    Tancar sessió
                                </x-dropdown-link>
                            </form>
                        </x-slot>
                    </x-dropdown>
                @endauth
            </ul>
        </div>
    </div>
</nav>
