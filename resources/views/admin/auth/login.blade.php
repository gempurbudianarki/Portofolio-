@extends('layouts.auth')

@section('title', 'Login Admin')

@section('content')
<div class="w-full">
    <div class="text-center mb-8 animate-float">
        <a href="{{ route('portfolio.index') }}" class="inline-flex items-center justify-center w-14 h-14 rounded-2xl bg-amber-500 hover:bg-amber-400 transition-colors shadow-lg shadow-amber-500/10 mb-5 group">
            <svg class="w-7 h-7 text-black group-hover:scale-110 transition-transform" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
            </svg>
        </a>
        <h1 class="text-2xl font-bold text-white tracking-tight">Admin Portal</h1>
        <p class="text-xs text-zinc-500 mt-1.5">Silakan masuk untuk mengelola portofolio Anda</p>
    </div>

    <div class="border border-zinc-800/80 rounded-2xl bg-zinc-900/40 backdrop-blur-xl p-6 sm:p-8 shadow-2xl relative overflow-hidden">
        {{-- Thin top highlight line --}}
        <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-amber-500/30 to-transparent"></div>

        <form action="{{ route('admin.login.store') }}" method="POST" class="space-y-5">
            @csrf

            <div>
                <label class="block text-[11px] font-semibold text-zinc-400 uppercase tracking-wider mb-2">Email Address</label>
                <input
                    type="email"
                    name="email"
                    value="{{ old('email') }}"
                    required
                    autofocus
                    placeholder="admin@example.com"
                    class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-white text-sm placeholder-zinc-600 focus:outline-none focus:border-amber-500/40 focus:ring-1 focus:ring-amber-500/10 transition-all">
                @error('email')
                    <p class="text-red-400 text-[10px] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <div class="flex items-center justify-between mb-2">
                    <label class="block text-[11px] font-semibold text-zinc-400 uppercase tracking-wider">Password</label>
                </div>
                <input
                    type="password"
                    name="password"
                    required
                    placeholder="••••••••"
                    class="w-full bg-zinc-950 border border-zinc-800 rounded-xl px-4 py-3 text-white text-sm placeholder-zinc-600 focus:outline-none focus:border-amber-500/40 focus:ring-1 focus:ring-amber-500/10 transition-all">
                @error('password')
                    <p class="text-red-400 text-[10px] mt-1.5 font-medium">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex items-center justify-between pt-1">
                <div class="flex items-center gap-2.5">
                    <input type="checkbox" name="remember" id="remember" class="w-4 h-4 rounded border-zinc-800 bg-zinc-950 text-amber-500 focus:ring-amber-500/10 focus:ring-offset-zinc-900">
                    <label for="remember" class="text-xs text-zinc-400 font-medium select-none cursor-pointer">Ingat saya</label>
                </div>
                <a href="{{ route('portfolio.index') }}" class="text-xs text-zinc-500 hover:text-amber-500 transition-colors">Kembali ke Beranda</a>
            </div>

            <button type="submit" class="w-full bg-amber-500 hover:bg-amber-400 text-black font-bold rounded-xl py-3.5 text-sm transition-all active:scale-[0.98] shadow-lg shadow-amber-500/5 mt-2">
                Masuk ke Dashboard &rarr;
            </button>
        </form>
    </div>
</div>
@endsection
