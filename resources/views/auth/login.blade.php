@extends('layouts.app')

@section('title', 'Login Admin – ' . $site_name)

@section('content')
<div class="max-w-sm mx-auto px-4 py-16">

    <div class="text-center mb-7">
        <div class="w-12 h-12 bg-blue-50 border border-blue-100 rounded-2xl flex items-center justify-center mx-auto mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5.121 17.804A13.937 13.937 0 0112 16c2.5 0 4.847.655 6.879 1.804M15 10a3 3 0 11-6 0 3 3 0 016 0m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
            </svg>
        </div>
        <h2 class="text-2xl font-extrabold text-slate-900">Login Admin</h2>
        <p class="text-slate-400 text-sm mt-1">Masuk ke panel manajemen wisata</p>
    </div>

    <div class="bg-white rounded-2xl border border-slate-100 p-6 shadow-sm">
        <form action="{{ route('admin.login.submit') }}" method="POST" class="space-y-4">
            @csrf

            <div>
                <label for="email" class="block text-sm font-bold text-slate-700 mb-1.5">Email</label>
                <input type="email" name="email" id="email" value="{{ old('email') }}" required autofocus
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors"
                    placeholder="admin@email.com">
                @error('email')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="password" class="block text-sm font-bold text-slate-700 mb-1.5">Password</label>
                <input type="password" name="password" id="password" required
                    class="w-full px-4 py-3 border border-slate-200 rounded-xl text-sm text-slate-800 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-400 bg-white placeholder-slate-300 transition-colors"
                    placeholder="••••••••">
                @error('password')
                    <p class="text-rose-500 text-xs mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center">
                <input type="checkbox" name="remember" id="remember" class="h-4 w-4 text-blue-600 focus:ring-blue-500 border-slate-300 rounded">
                <label for="remember" class="ml-2 text-sm text-slate-600 font-medium">Ingat saya</label>
            </div>

            <button type="submit"
                class="w-full bg-blue-600 hover:bg-blue-700 active:scale-95 text-white font-extrabold py-3 px-4 rounded-xl text-sm transition-all duration-150 shadow-sm mt-2">
                Masuk ke Panel Admin
            </button>
        </form>
    </div>

    <div class="text-center mt-5">
        <a href="{{ route('home') }}" class="text-sm text-slate-400 hover:text-blue-600 transition-colors font-semibold">
            ← Kembali ke Halaman Utama
        </a>
    </div>

</div>
@endsection
