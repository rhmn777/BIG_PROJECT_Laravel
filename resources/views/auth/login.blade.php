@extends('layouts.guest')

@section('title', 'Login - Sewa iPhone')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-1">Masuk ke Sistem</h1>
    <p class="text-xs text-slate-500 mb-5">Gunakan akun tim untuk mengelola unit, penyewa, dan transaksi sewa.</p>

    @if (session('status'))
        <div class="mb-4 rounded-lg bg-emerald-100 border border-emerald-300 text-emerald-800 px-3 py-2 text-xs">
            {{ session('status') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-3 py-2 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autofocus autocomplete="username"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="current-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div class="flex items-center justify-between text-xs">
            <label class="inline-flex items-center gap-2 text-slate-600">
                <input type="checkbox" name="remember" class="rounded border-slate-300 text-sky-600">
                <span>Ingat saya</span>
            </label>

            @if (Route::has('password.request'))
                <a href="{{ route('password.request') }}" class="text-sky-600 hover:underline font-medium">
                    Lupa password?
                </a>
            @endif
        </div>

        <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm py-2.5 rounded-lg transition">
            Login
        </button>
    </form>

    @if (Route::has('register'))
        <p class="text-center text-xs text-slate-600 mt-5 pt-4 border-t border-slate-100">
            Belum punya akun?
            <a href="{{ route('register') }}" class="text-sky-600 hover:underline font-semibold">Daftar akun baru</a>
        </p>
    @endif
@endsection