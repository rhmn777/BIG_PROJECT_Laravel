@extends('layouts.guest')

@section('title', 'Register - Sewa iPhone')

@section('content')
    <h1 class="text-xl font-bold text-slate-900 mb-1">Registrasi Akun</h1>
    <p class="text-xs text-slate-500 mb-5">Buat akun baru untuk mengakses dashboard operasional sewa iPhone.</p>

    @if ($errors->any())
        <div class="mb-4 rounded-lg bg-rose-100 border border-rose-300 text-rose-800 px-3 py-2 text-xs">
            <ul class="list-disc pl-4 space-y-1">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('register') }}" class="space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nama Lengkap</label>
            <input id="name" type="text" name="name" value="{{ old('name') }}" required autofocus autocomplete="name"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Email</label>
            <input id="email" type="email" name="email" value="{{ old('email') }}" required autocomplete="username"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Password</label>
            <input id="password" type="password" name="password" required autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <div>
            <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Konfirmasi Password</label>
            <input id="password_confirmation" type="password" name="password_confirmation" required autocomplete="new-password"
                   class="w-full rounded-lg border border-slate-300 px-3 py-2 text-sm focus:border-sky-500 focus:outline-none">
        </div>

        <button type="submit" class="w-full bg-sky-600 hover:bg-sky-700 text-white font-medium text-sm py-2.5 rounded-lg transition">
            Daftar Sekarang
        </button>
    </form>

    <p class="text-center text-xs text-slate-600 mt-5 pt-4 border-t border-slate-100">
        Sudah punya akun?
        <a href="{{ route('login') }}" class="text-sky-600 hover:underline font-semibold">Login di sini</a>
    </p>
@endsection