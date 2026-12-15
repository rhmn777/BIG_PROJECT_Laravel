<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Autentikasi - Sewa iPhone')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-slate-100 text-slate-800 min-h-screen flex flex-col justify-center items-center px-4 py-8">
    <div class="mb-6 text-center">
        <a href="{{ route('dashboard') }}" class="text-2xl font-bold tracking-wide text-slate-900">
            iRent<span class="text-sky-600">Pro</span>
        </a>
        <p class="text-xs text-slate-500 mt-1">Sistem Informasi Penyewaan iPhone</p>
    </div>

    <div class="w-full max-w-md bg-white rounded-xl shadow-sm border border-slate-200 p-6">
        @yield('content')
    </div>
</body>
</html>