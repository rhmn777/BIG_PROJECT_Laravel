<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Sistem Informasi Sewa iPhone')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen">
    <nav class="bg-slate-900 text-white shadow">
        <div class="max-w-7xl mx-auto px-4 py-3 flex flex-wrap items-center justify-between gap-3">
            <a href="{{ route('dashboard') }}" class="font-bold text-lg tracking-wide">
                iRent<span class="text-sky-400">Pro</span>
            </a>

            <div class="flex flex-wrap items-center gap-4 text-sm">
                <a href="{{ route('dashboard') }}" class="hover:text-sky-400 {{ request()->routeIs('dashboard') ? 'text-sky-400 font-semibold' : '' }}">Dashboard</a>
                <a href="{{ route('iphone-models.index') }}" class="hover:text-sky-400 {{ request()->routeIs('iphone-models.*') ? 'text-sky-400 font-semibold' : '' }}">Model & Tarif</a>
                <a href="{{ route('iphone-units.index') }}" class="hover:text-sky-400 {{ request()->routeIs('iphone-units.*') ? 'text-sky-400 font-semibold' : '' }}">Unit iPhone</a>
                <a href="{{ route('renters.index') }}" class="hover:text-sky-400 {{ request()->routeIs('renters.*') ? 'text-sky-400 font-semibold' : '' }}">Penyewa</a>
                <a href="{{ route('rentals.index') }}" class="hover:text-sky-400 {{ request()->routeIs('rentals.*') ? 'text-sky-400 font-semibold' : '' }}">Transaksi Sewa</a>

                @auth
                    <span class="text-slate-300 text-xs">{{ auth()->user()->name }}</span>
                    <form method="POST" action="{{ route('logout') }}" class="inline">
                        @csrf
                        <button type="submit" class="bg-rose-600 hover:bg-rose-700 px-3 py-1 rounded text-xs font-medium">
                            Logout
                        </button>
                    </form>
                @endauth
            </div>
        </div>
    </nav>

    <main id="app" class="max-w-7xl mx-auto px-4 py-6">
        @if (session('success'))
            <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-4 py-3 text-sm">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-4 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 text-sm">
                {{ session('error') }}
            </div>
        @endif

        @if ($errors->any())
            <div class="mb-4 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-4 py-3 text-sm">
                <ul class="list-disc pl-5 space-y-1">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>