<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" data-theme="emerald">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', 'Administration') | {{ config('app.name', 'Gestion Bar') }}</title>

    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @stack('styles')
</head>
<body class="min-h-screen bg-base-200">

<div class="drawer lg:drawer-open">
    <input id="admin-drawer" type="checkbox" class="drawer-toggle">

    {{-- Contenu principal --}}
    <div class="drawer-content flex flex-col">

        {{-- Barre du haut --}}
        <header class="navbar bg-base-100 shadow-sm sticky top-0 z-30">
            @include('partials.logout')
            <div class="flex-none lg:hidden">
                <label for="admin-drawer" class="btn btn-square btn-ghost" aria-label="Ouvrir le menu">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" class="h-6 w-6 stroke-current">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/>
                    </svg>
                </label>
            </div>

            <div class="flex-1 px-2">
                <h1 class="text-lg font-semibold">@yield('page-title', 'Tableau de bord')</h1>
            </div>

            <div class="flex-none">
                <div class="dropdown dropdown-end">
                    <div tabindex="0" role="button" class="btn btn-ghost gap-2">
                        <div class="avatar avatar-placeholder">
                            <div class="bg-primary text-primary-content w-8 rounded-full">
                                <span class="text-sm">{{ strtoupper(substr(auth()->user()->name ?? 'A', 0, 1)) }}</span>
                            </div>
                        </div>
                        <span class="hidden sm:inline">{{ auth()->user()->name ?? 'Administrateur' }}</span>
                    </div>
                    <ul tabindex="0" class="menu dropdown-content bg-base-100 rounded-box z-40 mt-3 w-52 p-2 shadow">
                        <li><a href="#">Mon profil</a></li>
                        <li>
                            <form method="POST" action="{{ Route::has('logout') ? route('logout') : '#' }}">
                                @csrf
                                <button type="submit" class="w-full text-left">Déconnexion</button>
                            </form>
                        </li>
                    </ul>
                </div>
            </div>
        </header>

        {{-- Page --}}
        <main class="flex-1 p-4 lg:p-6">

            {{-- Messages flash --}}
            @if (session('success'))
                <div role="alert" class="alert alert-success alert-soft mb-4">
                    <span>{{ session('success') }}</span>
                </div>
            @endif

            @if (session('error'))
                <div role="alert" class="alert alert-error alert-soft mb-4">
                    <span>{{ session('error') }}</span>
                </div>
            @endif

            @if ($errors->any())
                <div role="alert" class="alert alert-warning alert-soft mb-4">
                    <ul class="list-disc list-inside">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            @yield('content')
        </main>

        <footer class="footer footer-center p-4 text-base-content/60 text-sm">
            <p>&copy; {{ date('Y') }} {{ config('app.name', 'Gestion Bar') }}</p>
        </footer>
    </div>

    {{-- Menu latéral --}}
    <aside class="drawer-side z-40">
        <label for="admin-drawer" aria-label="Fermer le menu" class="drawer-overlay"></label>

        <div class="bg-base-100 min-h-full w-64 flex flex-col">
            <div class="p-4 border-b border-base-300">
                <a href="#" class="text-xl font-bold text-primary">🍸 {{ config('app.name', 'Gestion Bar') }}</a>
            </div>

            <ul class="menu w-full p-4 gap-1">
                <li class="menu-title">Général</li>
                <li><a href="#" class="{{ request()->routeIs('admin.dashboard') ? 'menu-active' : '' }}">Tableau de bord</a></li>

                {{-- Gestion des produits --}}
                <li class="menu-title mt-2">Gestion des produits</li>
                <li>
                    <a href="{{ Route::has('admin.produits.index') ? route('admin.produits.index') : '#' }}"
                       class="{{ request()->routeIs('admin.produits.*') ? 'menu-active' : '' }}">
                        Produits
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.categories.index') ? route('admin.categories.index') : '#' }}"
                       class="{{ request()->routeIs('admin.categories.*') ? 'menu-active' : '' }}">
                        Catégories
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.contenances.index') ? route('admin.contenances.index') : '#' }}"
                       class="{{ request()->routeIs('admin.contenances.*') ? 'menu-active' : '' }}">
                        Contenances
                    </a>
                </li>

                {{-- Gestion des stocks --}}
                <li class="menu-title mt-2">Gestion des stocks</li>
                <li>
                    <a href="{{ Route::has('admin.stocks.index') ? route('admin.stocks.index') : '#' }}"
                       class="{{ request()->routeIs('admin.stocks.index') ? 'menu-active' : '' }}">
                        Stocks disponibles
                    </a>
                </li>
                <li>
                    <a href="{{ Route::has('admin.stocks.entrees.index') ? route('admin.stocks.entrees.index') : '#' }}"
                       class="{{ request()->routeIs('admin.stocks.entrees.*') ? 'menu-active' : '' }}">
                        Entrées de stock
                    </a>
                </li>

                {{-- Gestion des ventes --}}
                <li class="menu-title mt-2">Gestion des ventes</li>
                <li>
                    <a href="{{ Route::has('admin.ventes.index') ? route('admin.ventes.index') : '#' }}"
                       class="{{ request()->routeIs('admin.ventes.index') ? 'menu-active' : '' }}">
                        Ventes
                    </a>
                </li>
                <li><a href="#" class="{{ request()->routeIs('admin.tables.*') ? 'menu-active' : '' }}">Tables</a></li>

                <li class="menu-title mt-2">Administration</li>
                <li><a href="#" class="{{ request()->routeIs('admin.users.*') ? 'menu-active' : '' }}">Utilisateurs</a></li>
            </ul>
        </div>
    </aside>
</div>

@stack('scripts')
</body>
</html>
