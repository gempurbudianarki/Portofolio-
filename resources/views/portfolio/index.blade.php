@extends('layouts.portfolio')

@section('title', ($profile?->full_name ?? 'Gempur Budi Anarki') . ' — Software Architect & Cybersecurity Researcher')
@section('description', $profile?->short_bio ?? 'Software Architect, Laravel Specialist & Cybersecurity Researcher')
@section('og-image')
    @if($profile?->avatar)<meta property="og:image" content="{{ asset('storage/'.$profile->avatar) }}">@endif
@endsection

@section('body')
@php
    // Deteksi foto profil secara cerdas dari database atau fallback file di public storage
    $avatarUrl = null;
    if ($profile && $profile->avatar) {
        $avatarUrl = asset('storage/' . $profile->avatar);
    } elseif (file_exists(public_path('storage/profil.jpeg'))) {
        $avatarUrl = asset('storage/profil.jpeg');
    }

    // Link sosial media terverifikasi Gempur Budi Anarki
    $instagramUrl = 'https://www.instagram.com/gmprbdarki/#';
    $linkedinUrl = 'https://www.linkedin.com/in/gempur-budi-anarki-b8977b369/';
    $emailAddress = 'gempurbudianarki@gmail.com';
    $githubPrimaryUrl = $profile?->github_url ?? 'https://github.com/gempurbudianarki';
    $githubSecondaryUrl = $profile?->github_secondary_url ?? 'https://github.com/budigempur51-source';
@endphp

{{-- HEADER NAVIGATION --}}
<nav class="fixed top-0 inset-x-0 z-50 bg-[#020204]/60 backdrop-blur-2xl border-b border-white/[0.02] transition-all duration-300">
    <div class="max-w-6xl mx-auto px-6 h-20 flex items-center justify-between">
        <a href="#" class="flex items-center gap-3 font-bold text-xs no-underline group tracking-[0.2em] uppercase">
            @if($avatarUrl)
                <img src="{{ $avatarUrl }}" alt="" class="w-8 h-8 rounded-full border border-[#d4af37]/25 object-cover group-hover:border-[#d4af37] transition-all duration-500">
            @endif
            <span class="gold-text font-luxury-header font-black">Gempur</span>
        </a>
        <div class="hidden md:flex items-center gap-8 text-[9px] font-extrabold tracking-[0.25em] uppercase text-zinc-400">
            <a href="#projects" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">Projects</a>
            <a href="#about" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">About</a>
            <a href="#skills" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">Skills</a>
            <a href="#philosophy" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">Philosophy</a>
            @if($profile?->education)
                <a href="#history" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">History</a>
            @endif
            <a href="#contact" class="text-zinc-500 hover:text-[#d4af37] no-underline transition-colors duration-300">Contact</a>
        </div>
    </div>
</nav>

{{-- HERO SECTION (Split Layout & Parallax depth) --}}
<section class="relative min-h-screen flex items-center overflow-hidden py-32 bg-[#020204]">
    {{-- Ambient mesh lights --}}
    <div class="absolute inset-0 bg-[#020204] z-0">
        <div class="absolute top-1/4 left-1/4 w-[500px] h-[500px] bg-amber-500/[0.008] rounded-full blur-[130px] animate-pulse-ring pointer-events-none"></div>
        <div class="absolute bottom-1/4 right-1/4 w-[600px] h-[600px] bg-[#d4af37]/[0.005] rounded-full blur-[150px] animate-pulse-ring pointer-events-none"></div>
    </div>
    
    <canvas id="particles" class="absolute inset-0 pointer-events-none z-0"></canvas>
    <div class="absolute inset-0 dot-grid-dark opacity-40 z-0"></div>

    <div class="relative z-10 max-w-6xl mx-auto px-6 w-full grid grid-cols-1 md:grid-cols-12 gap-16 items-center">
        {{-- Left: Asymmetric Avatar Column --}}
        <div class="md:col-span-5 flex justify-center order-1 md:order-2">
            <div class="hero-avatar-wrapper relative group cursor-pointer">
                {{-- Double Ring Pulse --}}
                <div class="absolute -inset-8 rounded-full border border-[#d4af37]/10 animate-pulse-ring"></div>
                <div class="absolute -inset-4 rounded-full border border-white/5"></div>
                
                {{-- Main Avatar Container --}}
                <div class="relative w-48 h-48 sm:w-64 sm:h-64 rounded-full p-[2px] bg-gradient-to-br from-[#aa7c11] via-[#d4af37] to-[#f3e5ab] shadow-2xl transition-transform duration-1000 group-hover:rotate-6">
                    <div class="w-full h-full rounded-full bg-[#020204] p-2 overflow-hidden">
                        @if($avatarUrl)
                            <img src="{{ $avatarUrl }}" alt="Gempur Budi Anarki" class="w-full h-full rounded-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        @else
                            <div class="w-full h-full rounded-full bg-zinc-900 flex items-center justify-center text-7xl font-black text-amber-500 font-luxury-header">G</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Right: High-End Typographical Copy Column --}}
        <div class="md:col-span-7 flex flex-col items-start text-left order-2 md:order-1">
            {{-- Available Status Badge (Clean Node) --}}
            <div class="inline-flex items-center gap-3 text-[9px] font-extrabold tracking-[0.25em] uppercase text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full mb-8 shadow-inner">
                <span class="w-1.5 h-1.5 bg-[#d4af37] rounded-full animate-ping"></span>
                @if(($profile?->available_status ?? 'available') === 'available')
                    Industry-Ready Consultant
                @elseif(($profile?->available_status ?? 'available') === 'busy')
                    Active System Research
                @else
                    Open for Strategic Tech Collaboration
                @endif
            </div>

            {{-- Main Name --}}
            <h1 class="text-4xl sm:text-6xl md:text-7xl font-black tracking-tight text-white leading-[1.05] mb-6 uppercase">
                <span class="block">Gempur</span>
                <span class="gold-text block font-luxury-header">Budi Anarki</span>
            </h1>

            {{-- Dynamic Typing Text --}}
            <div class="flex items-center gap-2 text-base sm:text-lg font-bold tracking-wider text-zinc-400 mb-8 h-8">
                <span id="typing" class="text-white"></span><span class="typing-cursor"></span>
            </div>

            {{-- Bio Brief --}}
            <p class="text-zinc-500 text-xs sm:text-sm max-w-xl mb-12 leading-relaxed tracking-wide font-medium">
                {{ $profile?->short_bio ?? 'Software Architect, Laravel Specialist & Cybersecurity Researcher.' }}
            </p>

            {{-- Action Buttons --}}
            <div class="flex flex-col sm:flex-row items-center gap-4 mb-16 w-full sm:w-auto">
                <a href="#projects" class="w-full sm:w-auto text-center bg-[#d4af37] hover:bg-[#e6c87a] text-black font-extrabold rounded-xl px-10 py-5 text-[9px] tracking-[0.25em] uppercase no-underline transition-all duration-300 hover:scale-105 active:scale-95 shadow-xl shadow-[#d4af37]/5">
                    Explore Engine
                </a>
                <a href="#contact" class="w-full sm:w-auto text-center border border-white/5 hover:border-[#d4af37]/30 text-zinc-400 hover:text-[#d4af37] bg-white/[0.01] hover:bg-white/[0.02] rounded-xl px-10 py-5 text-[9px] tracking-[0.25em] uppercase font-extrabold no-underline transition-all duration-300">
                    Initiate Contact
                </a>
            </div>

            {{-- Dashboard Stats Dashboard --}}
            <div class="grid grid-cols-3 gap-8 sm:gap-12 border-t border-white/5 pt-8 w-full max-w-lg">
                <div>
                    <span class="counter text-2xl sm:text-3xl font-black text-white" data-target="{{ $githubStats['total_repos'] }}">0</span>
                    <p class="text-[9px] text-zinc-500 font-extrabold uppercase tracking-[0.2em] mt-2">Repositories</p>
                </div>
                <div>
                    <span class="counter text-2xl sm:text-3xl font-black text-white" data-target="{{ $githubStats['followers'] }}">0</span>
                    <p class="text-[9px] text-zinc-500 font-extrabold uppercase tracking-[0.2em] mt-2">Followers</p>
                </div>
                <div>
                    <span class="text-2xl sm:text-3xl font-black text-white">{{ count($projects ?? []) }}</span>
                    <p class="text-[9px] text-zinc-500 font-extrabold uppercase tracking-[0.2em] mt-2">Deployments</p>
                </div>
            </div>
        </div>
    </div>
</section>

{{-- PROJECTS SECTION (Horizontal slow marquee train) --}}
<section id="projects" class="py-36 bg-[#020204] relative border-t border-white/[0.01] overflow-hidden">
    <div class="max-w-6xl mx-auto px-6 mb-16">
        <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Engineering</span>
        <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight font-luxury-header uppercase">Proyek &amp; Repositori</h2>
        <div class="w-16 h-[2px] bg-[#d4af37] mt-5 mb-3"></div>
        <p class="text-zinc-500 text-xs sm:text-sm font-medium tracking-wide">
            Galeri rekayasa sistem yang terintegrasi real-time. Arahkan kursor untuk menjeda pergerakan otomatis dan menjelajahi arsitektur 3D.
        </p>
    </div>

    {{-- Infinite Auto-Scrolling Marquee Rail Track --}}
    <div class="relative w-full overflow-hidden py-12 select-none">
        {{-- Luxury side faded blur overlays --}}
        <div class="absolute left-0 top-0 bottom-0 w-24 sm:w-48 bg-gradient-to-r from-[#020204] to-transparent z-20 pointer-events-none"></div>
        <div class="absolute right-0 top-0 bottom-0 w-24 sm:w-48 bg-gradient-to-l from-[#020204] to-transparent z-20 pointer-events-none"></div>

        {{-- Moving Track (paused on CSS hover) --}}
        <div class="flex animate-marquee gap-8">
            
            {{-- Set 1 --}}
            @foreach($projects as $project)
                <div class="project-card tilt glass-premium card-hover-gold overflow-hidden flex flex-col justify-between min-w-[300px] sm:min-w-[380px] max-w-[380px] border border-white/[0.02] bg-[#050508]/80 relative shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#d4af37]/[0.01] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                    {{-- Card Image Header --}}
                    <div class="relative w-full aspect-video overflow-hidden border-b border-white/[0.03] bg-zinc-950">
                        @if(!empty($project['thumbnail']))
                            <img src="{{ asset('storage/'.$project['thumbnail']) }}" alt="" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        @else
                            @php
                                $categoryLower = strtolower($project['category']);
                                $gradient = 'from-[#0a0a0f] to-[#020204]';
                                if (str_contains($categoryLower, 'web') || str_contains($categoryLower, 'app')) {
                                    $gradient = 'from-[#0b1220] via-[#05080f] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'cyber') || str_contains($categoryLower, 'bounty') || str_contains($categoryLower, 'security')) {
                                    $gradient = 'from-[#20070b] via-[#0f0305] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'ai') || str_contains($categoryLower, 'ml') || str_contains($categoryLower, 'recognition') || str_contains($categoryLower, 'deep')) {
                                    $gradient = 'from-[#06180e] via-[#030c07] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'fintech') || str_contains($categoryLower, 'trade') || str_contains($categoryLower, 'trading')) {
                                    $gradient = 'from-[#1a1104] via-[#0d0802] to-[#020204]';
                                }
                            @endphp
                            <div class="w-full h-full bg-gradient-to-br {{ $gradient }} flex items-center justify-center relative">
                                <div class="absolute inset-0 dot-grid-dark opacity-30"></div>
                                {{-- Minimal SVG Icon based on category --}}
                                @if(str_contains($categoryLower, 'web') || str_contains($categoryLower, 'app'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" /></svg>
                                @elseif(str_contains($categoryLower, 'cyber') || str_contains($categoryLower, 'bounty') || str_contains($categoryLower, 'security'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                                @elseif(str_contains($categoryLower, 'ai') || str_contains($categoryLower, 'ml') || str_contains($categoryLower, 'recognition'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v17.792m0-17.792a9.003 9.003 0 00-6.75 8.708 9.003 9.003 0 006.75 8.708m0-17.792a9.003 9.003 0 016.75 8.708 9.003 9.003 0 01-6.75 8.708M3.05 12h17.9m-17.9 0a9.003 9.003 0 016.75-8.708M3.05 12a9.003 9.003 0 006.75 8.708m6.75-17.792a9.003 9.003 0 014.25 8.708 9.003 9.003 0 01-4.25 8.708m0-17.792a9.003 9.003 0 00-4.25 8.708 9.003 9.003 0 004.25 8.708M20.95 12a9.003 9.003 0 00-4.25-8.708M20.95 12a9.003 9.003 0 01-4.25 8.708" /></svg>
                                @else
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" /></svg>
                                @endif
                            </div>
                        @endif

                        {{-- Badges --}}
                        <div class="absolute top-4 left-4">
                            <span class="text-[8px] font-extrabold text-[#d4af37] bg-black/90 border border-[#d4af37]/20 px-3.5 py-1.5 rounded-md uppercase tracking-[0.2em]">{{ $project['category'] }}</span>
                        </div>
                        @if($project['is_featured'] ?? false)
                            <div class="absolute top-4 right-4">
                                <span class="text-[8px] font-extrabold text-black bg-[#d4af37] border border-[#f3e5ab] px-3 py-1 rounded-md uppercase tracking-[0.15em]">Featured</span>
                            </div>
                        @endif
                    </div>

                    {{-- Details --}}
                    <div class="p-8 flex-1 flex flex-col justify-between relative z-10">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-white mb-3 tracking-wide">{{ $project['title'] }}</h3>
                            <p class="text-xs text-zinc-500 leading-relaxed line-clamp-3 mb-6 tracking-wide font-medium">{{ $project['description'] }}</p>
                        </div>

                        <div class="space-y-5 pt-3">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(($project['tags'] ?? []) as $tag)
                                    <span class="text-[8px] text-zinc-400 bg-white/[0.01] border border-white/5 px-3 py-1.5 rounded font-bold tracking-widest uppercase">{{ trim($tag) }}</span>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-white/[0.03]">
                                <span class="text-[8px] text-zinc-600 font-mono tracking-[0.25em] uppercase font-bold">Source Engine</span>
                                <div class="flex items-center gap-4">
                                    @if(!empty($project['live_url']))
                                        <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener" class="text-zinc-500 hover:text-[#d4af37] transition-colors duration-300" title="Demo Aplikasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                        </a>
                                    @endif
                                    @if(!empty($project['repo_url']))
                                        <a href="{{ $project['repo_url'] }}" target="_blank" rel="noopener" class="text-zinc-500 hover:text-[#d4af37] transition-colors duration-300" title="Repositori Git">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            {{-- Set 2 (Duplikasi untuk Infinite Loop) --}}
            @foreach($projects as $project)
                <div class="project-card tilt glass-premium card-hover-gold overflow-hidden flex flex-col justify-between min-w-[300px] sm:min-w-[380px] max-w-[380px] border border-white/[0.02] bg-[#050508]/80 relative shadow-2xl">
                    <div class="absolute inset-0 bg-gradient-to-b from-[#d4af37]/[0.01] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700"></div>

                    {{-- Card Image Header --}}
                    <div class="relative w-full aspect-video overflow-hidden border-b border-white/[0.03] bg-zinc-950">
                        @if(!empty($project['thumbnail']))
                            <img src="{{ asset('storage/'.$project['thumbnail']) }}" alt="" class="w-full h-full object-cover transition-transform duration-1000 group-hover:scale-105">
                        @else
                            @php
                                $categoryLower = strtolower($project['category']);
                                $gradient = 'from-[#0a0a0f] to-[#020204]';
                                if (str_contains($categoryLower, 'web') || str_contains($categoryLower, 'app')) {
                                    $gradient = 'from-[#0b1220] via-[#05080f] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'cyber') || str_contains($categoryLower, 'bounty') || str_contains($categoryLower, 'security')) {
                                    $gradient = 'from-[#20070b] via-[#0f0305] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'ai') || str_contains($categoryLower, 'ml') || str_contains($categoryLower, 'recognition') || str_contains($categoryLower, 'deep')) {
                                    $gradient = 'from-[#06180e] via-[#030c07] to-[#020204]';
                                } elseif (str_contains($categoryLower, 'fintech') || str_contains($categoryLower, 'trade') || str_contains($categoryLower, 'trading')) {
                                    $gradient = 'from-[#1a1104] via-[#0d0802] to-[#020204]';
                                }
                            @endphp
                            <div class="w-full h-full bg-gradient-to-br {{ $gradient }} flex items-center justify-center relative">
                                <div class="absolute inset-0 dot-grid-dark opacity-30"></div>
                                @if(str_contains($categoryLower, 'web') || str_contains($categoryLower, 'app'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 21a9.004 9.004 0 008.716-6.747M12 21a9.004 9.004 0 01-8.716-6.747M12 21c2.485 0 4.5-4.03 4.5-9S14.485 3 12 3m0 18c-2.485 0-4.5-4.03-4.5-9S9.515 3 12 3m0 0a8.997 8.997 0 017.843 4.582M12 3a8.997 8.997 0 00-7.843 4.582m15.686 0A11.953 11.953 0 0112 10.5c-2.998 0-5.74-1.1-7.843-2.918m15.686 0A8.959 8.959 0 0121 12c0 .778-.099 1.533-.284 2.253m0 0A17.919 17.919 0 0112 16.5c-3.162 0-6.133-.815-8.716-2.247m0 0A9.015 9.015 0 013 12c0-.778.099-1.533.284-2.253" /></svg>
                                @elseif(str_contains($categoryLower, 'cyber') || str_contains($categoryLower, 'bounty') || str_contains($categoryLower, 'security'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z" /></svg>
                                @elseif(str_contains($categoryLower, 'ai') || str_contains($categoryLower, 'ml') || str_contains($categoryLower, 'recognition'))
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 3.104v17.792m0-17.792a9.003 9.003 0 00-6.75 8.708 9.003 9.003 0 006.75 8.708m0-17.792a9.003 9.003 0 016.75 8.708 9.003 9.003 0 01-6.75 8.708M3.05 12h17.9m-17.9 0a9.003 9.003 0 016.75-8.708M3.05 12a9.003 9.003 0 006.75 8.708m6.75-17.792a9.003 9.003 0 014.25 8.708 9.003 9.003 0 01-4.25 8.708m0-17.792a9.003 9.003 0 00-4.25 8.708 9.003 9.003 0 004.25 8.708M20.95 12a9.003 9.003 0 00-4.25-8.708M20.95 12a9.003 9.003 0 01-4.25 8.708" /></svg>
                                @else
                                    <svg class="w-10 h-10 text-zinc-700" fill="none" stroke="currentColor" stroke-width="1" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.25 6.75L22.5 12l-5.25 5.25m-10.5 0L1.5 12l5.25-5.25m7.5-3l-4.5 16.5" /></svg>
                                @endif
                            </div>
                        @endif

                        {{-- Badges --}}
                        <div class="absolute top-4 left-4">
                            <span class="text-[8px] font-extrabold text-[#d4af37] bg-black/90 border border-[#d4af37]/20 px-3.5 py-1.5 rounded-md uppercase tracking-[0.2em]">{{ $project['category'] }}</span>
                        </div>
                        @if($project['is_featured'] ?? false)
                            <div class="absolute top-4 right-4">
                                <span class="text-[8px] font-extrabold text-black bg-[#d4af37] border border-[#f3e5ab] px-3 py-1 rounded-md uppercase tracking-[0.15em]">Featured</span>
                            </div>
                        @endif
                    </div>

                    {{-- Details --}}
                    <div class="p-8 flex-1 flex flex-col justify-between relative z-10">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-white mb-3 tracking-wide">{{ $project['title'] }}</h3>
                            <p class="text-xs text-zinc-500 leading-relaxed line-clamp-3 mb-6 tracking-wide font-medium">{{ $project['description'] }}</p>
                        </div>

                        <div class="space-y-5 pt-3">
                            <div class="flex flex-wrap gap-1.5">
                                @foreach(($project['tags'] ?? []) as $tag)
                                    <span class="text-[8px] text-zinc-400 bg-white/[0.01] border border-white/5 px-3 py-1.5 rounded font-bold tracking-widest uppercase">{{ trim($tag) }}</span>
                                @endforeach
                            </div>

                            <div class="flex items-center justify-between pt-4 border-t border-white/[0.03]">
                                <span class="text-[8px] text-zinc-600 font-mono tracking-[0.25em] uppercase font-bold">Source Engine</span>
                                <div class="flex items-center gap-4">
                                    @if(!empty($project['live_url']))
                                        <a href="{{ $project['live_url'] }}" target="_blank" rel="noopener" class="text-zinc-500 hover:text-[#d4af37] transition-colors duration-300" title="Demo Aplikasi">
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width.5="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M13.5 6H5.25A2.25 2.25 0 003 8.25v10.5A2.25 2.25 0 005.25 21h10.5A2.25 2.25 0 0018 18.75V10.5m-10.5 6L21 3m0 0h-5.25M21 3v5.25" /></svg>
                                        </a>
                                    @endif
                                    @if(!empty($project['repo_url']))
                                        <a href="{{ $project['repo_url'] }}" target="_blank" rel="noopener" class="text-zinc-500 hover:text-[#d4af37] transition-colors duration-300" title="Repositori Git">
                                            <svg class="w-4 h-4" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                                        </a>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- ABOUT SECTION (Splitted typographic grid layout) --}}
<section id="about" class="reveal py-36 px-6 bg-[#020204]">
    <div class="max-w-6xl mx-auto">
        <div class="grid grid-cols-1 lg:grid-cols-12 gap-16 items-start">
            {{-- Left: Mission statement quote --}}
            <div class="lg:col-span-5">
                <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-6">Misi Teknik</span>
                <h3 class="text-2xl sm:text-4xl font-extrabold text-white leading-tight uppercase font-luxury-header tracking-wide mb-8">
                    Rekayasa Tanpa Batas.<br>Keamanan Tanpa Kompromi.
                </h3>
                <div class="w-12 h-1 bg-[#d4af37] mb-8"></div>
                <p class="text-zinc-500 text-xs sm:text-sm leading-relaxed tracking-wide font-medium">
                    Setiap arsitektur web modern harus dibangun di atas fondasi kode yang kokoh, performa yang lincah, dan sistem keamanan yang tidak tertembus.
                </p>
            </div>

            {{-- Right: High-End Bio Description --}}
            <div class="lg:col-span-7 glass-premium p-8 sm:p-12 bg-zinc-950/40 relative overflow-hidden border border-white/[0.02]">
                <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#d4af37]/15 to-transparent"></div>
                <div class="space-y-10">
                    <div class="space-y-4">
                        <h4 class="text-xs font-black uppercase text-[#d4af37] tracking-[0.25em]">The Software Architect</h4>
                        <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed tracking-wide font-medium">
                            Sebagai perancang perangkat lunak, saya mendedikasikan keahlian dalam menyusun arsitektur sistem berbasis Laravel, API terdistribusi, dan aplikasi real-time. Melalui basis pendidikan Ilmu Komputer di Universitas Bina Bangsa Getsempena (FSTIK), saya menggabungkan teori komputasi ilmiah dengan praktik pengembangan rekayasa perangkat lunak modern untuk melahirkan produk digital siap rilis.
                        </p>
                    </div>

                    <div class="space-y-4">
                        <h4 class="text-xs font-black uppercase text-[#d4af37] tracking-[0.25em]">The Cyber Defender</h4>
                        <p class="text-zinc-400 text-xs sm:text-sm leading-relaxed tracking-wide font-medium">
                            Di bidang keamanan siber, fokus riset saya mengarah pada vulnerability research, audit kode sumber, serta bug hunting. Pengalaman kepemimpinan taktis sebagai Ketua Promosi HIMASTER dan Wakil Ketua Penanggung Jawab UKM Pemrograman UBBG memperkuat kapabilitas saya dalam memimpin tim teknik, mengorkestrasi proyek secara agil, dan mengomunikasikan risiko teknis secara presisi kepada para stakeholder industri.
                        </p>
                    </div>
                </div>

                @if($profile?->location)
                    <div class="flex items-center gap-3 mt-12 pt-6 border-t border-white/5 text-[10px] text-zinc-500 font-extrabold tracking-[0.15em] uppercase">
                        <svg class="w-4 h-4 text-[#d4af37]" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15 10.5a3 3 0 11-6 0 3 3 0 016 0z" /><path stroke-linecap="round" stroke-linejoin="round" d="M19.5 10.5c0 7.142-7.5 11.25-7.5 11.25s-7.5-4.108-7.5-11.25a3 3 0 013-3h3a3 3 0 013 3z" /></svg>
                        {{ $profile->location }}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

{{-- GITHUB STATISTICS PRESENCE --}}
<section id="github" class="reveal py-36 px-6 bg-[#020204] border-t border-white/[0.01] relative">
    <div class="max-w-4xl mx-auto">
        <div class="text-center mb-20">
            <span class="inline-flex items-center gap-3 text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">
                GitHub Core
            </span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">GitHub Presence</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
            <p class="text-zinc-500 text-xs sm:text-sm font-medium tracking-wide">Analisis kontribusi dinamis dari dua repositori kode utama.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            @foreach($githubStats['accounts'] as $account)
                <a href="{{ $account['url'] }}" target="_blank" rel="noopener" class="tilt glass-premium card-hover-gold p-8 no-underline block relative group overflow-hidden shadow-2xl">
                    <div class="absolute top-0 inset-x-0 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37]/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500"></div>
                    <div class="flex items-start justify-between mb-10">
                        <div class="flex items-center gap-4">
                            <div class="w-12 h-12 rounded-xl bg-white/[0.01] border border-white/5 flex items-center justify-center group-hover:bg-[#d4af37]/10 group-hover:border-[#d4af37]/20 transition-all duration-500">
                                <svg class="w-6 h-6 text-[#d4af37]" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                            </div>
                            <div>
                                <p class="font-bold text-white text-base leading-none mb-2 tracking-wide">{{ $account['username'] }}</p>
                                <p class="text-[8px] text-zinc-500 font-mono tracking-widest uppercase">github.com/{{ $account['username'] }}</p>
                            </div>
                        </div>
                        <svg class="w-4 h-4 text-zinc-700 shrink-0 transform group-hover:translate-x-1 group-hover:-translate-y-1 transition-transform duration-500" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25" /></svg>
                    </div>
                    <div class="flex items-center gap-10">
                        <div>
                            <span class="counter text-3xl font-black text-white" data-target="{{ $account['repos'] }}">0</span>
                            <p class="text-[8px] text-zinc-500 font-extrabold uppercase tracking-[0.2em] mt-2">Public Repos</p>
                        </div>
                        <div class="w-px h-10 bg-white/5"></div>
                        <div>
                            <span class="counter text-3xl font-black text-white" data-target="{{ $account['followers'] }}">0</span>
                            <p class="text-[8px] text-zinc-500 font-extrabold uppercase tracking-[0.2em] mt-2">Followers</p>
                        </div>
                    </div>
                </a>
            @endforeach
        </div>
    </div>
</section>

{{-- SKILLS SECTION (Minimal progress bars) --}}
<section id="skills" class="reveal py-36 px-6 bg-[#020204] relative">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-24">
            <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Toolkit</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">Tech Stack &amp; Skills</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
            <p class="text-zinc-500 text-xs sm:text-sm max-w-md mx-auto font-medium leading-relaxed tracking-wide">Kerangka sistem utama, bahasa pemrograman, dan metodologi keamanan yang kami operasikan.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @forelse($skills as $category => $categorySkills)
                <div class="skills-card glass-premium p-8 bg-zinc-950/20 border border-white/[0.02] shadow-2xl relative overflow-hidden">
                    <h3 class="text-[9px] font-black text-[#d4af37] uppercase tracking-[0.25em] mb-8 flex items-center gap-3">
                        <span class="w-1.5 h-1.5 bg-[#d4af37] rounded-full animate-pulse"></span>{{ $category }}
                    </h3>
                    <div class="space-y-6">
                        @foreach($categorySkills as $skill)
                            <div class="skill-row">
                                <div class="flex items-center justify-between mb-3">
                                    <div class="flex items-center gap-3">
                                        <span class="w-1.5 h-1.5 rounded-full shrink-0" style="{{ 'background-color: ' . ($skill->color ?? '#d4af37') . '; box-shadow: 0 0 6px ' . ($skill->color ?? '#d4af37') }}"></span>
                                        <span class="text-[12px] font-bold text-zinc-300 tracking-wide">{{ $skill->name }}</span>
                                    </div>
                                    <span class="skill-num text-[9px] text-[#d4af37] font-mono font-bold tracking-wider" data-target="{{ $skill->proficiency }}">0%</span>
                                </div>
                                <div class="w-full h-[2px] bg-white/5 rounded-full overflow-visible">
                                    <div class="skill-fill h-full rounded-full w-0" 
                                         style="{{ 'background-color: ' . ($skill->color ?? '#d4af37') . '; box-shadow: 0 0 10px ' . ($skill->color ?? '#d4af37') }}" 
                                         data-width="{{ $skill->proficiency }}"></div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @empty
                <div class="col-span-full text-center py-16 text-zinc-600 text-xs font-semibold tracking-widest uppercase">Database keahlian kosong.</div>
            @endforelse
        </div>
    </div>
</section>

{{-- PHILOSOPHY QUOTES SECTION (Premium Card Grid) --}}
<section id="philosophy" class="reveal py-36 px-6 bg-[#020204] border-t border-white/[0.01] relative">
    <div class="max-w-6xl mx-auto">
        <div class="text-center mb-24">
            <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Kontemplasi</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">Ruang Kontemplasi &amp; Filosofi</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
            <p class="text-zinc-500 text-xs sm:text-sm max-w-md mx-auto font-medium leading-relaxed tracking-wide">Kumpulan pemikiran besar dari para filsuf dan penulis dunia yang menjadi jangkar logika, kebijaksanaan, dan etos kerja.</p>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-8">
            @php
                $philosophicalQuotes = [
                    [
                        'quote' => 'Pendidikan bertujuan untuk mempertajam kecerdasan, memperkukuh kemauan, serta memperhalus perasaan.',
                        'author' => 'Tan Malaka',
                        'source' => 'Madilog & Aksi Massa',
                        'category' => 'Pendidikan & Perjuangan'
                    ],
                    [
                        'quote' => 'Orang boleh pandai setinggi langit, tapi selama ia tidak menulis, ia akan hilang di dalam masyarakat dan dari sejarah. Menulis adalah bekerja untuk keabadian.',
                        'author' => 'Pramoedya Ananta Toer',
                        'source' => 'Bumi Manusia',
                        'category' => 'Sastra & Keabadian'
                    ],
                    [
                        'quote' => 'Benturan pikiran melahirkan kebenaran.',
                        'author' => 'Tan Malaka',
                        'source' => 'Madilog',
                        'category' => 'Logika & Dialektika'
                    ],
                    [
                        'quote' => 'Kehidupan yang tidak diuji tidak layak untuk dijalani.',
                        'author' => 'Socrates',
                        'source' => 'Apologia',
                        'category' => 'Filsafat Klasik'
                    ],
                    [
                        'quote' => 'Cogito, ergo sum. Aku berpikir, maka aku ada.',
                        'author' => 'René Descartes',
                        'source' => 'Discourse on the Method',
                        'category' => 'Rasionalisme'
                    ],
                    [
                        'quote' => 'Dia yang memiliki \'mengapa\' untuk hidup dapat menanggung hampir semua \'bagaimana\'.',
                        'author' => 'Friedrich Nietzsche',
                        'source' => 'Götzen-Dämmerung',
                        'category' => 'Eksistensialisme'
                    ],
                    [
                        'quote' => 'Selama toko buku masih ada, selama itu pustaka bisa dibentuk kembali. Kalau perlu dan memang perlu, pakaian dan makanan dikurangi.',
                        'author' => 'Tan Malaka',
                        'source' => 'Madilog',
                        'category' => 'Pengetahuan'
                    ],
                    [
                        'quote' => 'Hanya ada dua pilihan: menjadi apatis atau mengikuti arus. Tetapi aku memilih untuk jadi manusia merdeka.',
                        'author' => 'Soe Hok Gie',
                        'source' => 'Catatan Seorang Demonstran',
                        'category' => 'Kebebasan Berpikir'
                    ],
                    [
                        'quote' => 'Tanda sejati dari kecerdasan bukanlah pengetahuan, melainkan imajinasi.',
                        'author' => 'Albert Einstein',
                        'source' => 'Essays in Science',
                        'category' => 'Kreativitas & Sains'
                    ]
                ];
            @endphp

            @foreach($philosophicalQuotes as $q)
                <div class="quote-card tilt glass-premium card-hover-gold p-8 bg-zinc-950/20 border border-white/[0.02] shadow-2xl relative overflow-hidden group hover:border-[#d4af37]/25 transition-all duration-500 flex flex-col justify-between">
                    {{-- Soft background gold aura --}}
                    <div class="absolute inset-0 bg-gradient-to-b from-[#d4af37]/[0.005] via-transparent to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-700 pointer-events-none"></div>
                    
                    {{-- Glowing gold border accent line on top --}}
                    <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#d4af37]/10 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-500 pointer-events-none"></div>

                    {{-- Quote SVG Icon --}}
                    <div class="absolute -top-4 -right-2 text-zinc-900/40 text-8xl font-serif select-none pointer-events-none group-hover:text-[#d4af37]/5 transition-colors duration-500">“</div>

                    <div class="relative z-10 space-y-6 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="inline-block text-[7px] font-black text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-2.5 py-1 rounded-md uppercase tracking-[0.2em] mb-4">
                                {{ $q['category'] }}
                            </span>
                            <p class="text-zinc-300 text-xs sm:text-sm font-medium italic leading-relaxed tracking-wide mb-6 group-hover:text-white transition-colors duration-300">
                                "{{ $q['quote'] }}"
                            </p>
                        </div>

                        <div class="pt-4 border-t border-white/[0.03] flex items-center justify-between">
                            <div>
                                <h4 class="text-xs font-black uppercase text-white tracking-[0.15em] group-hover:text-[#d4af37] transition-colors duration-300">{{ $q['author'] }}</h4>
                                <p class="text-[8px] text-zinc-500 font-mono tracking-widest uppercase mt-1">{{ $q['source'] }}</p>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</section>

{{-- EDUCATION & EXPERIENCE (Minimalistic vertical timeline) --}}
@if($profile?->education)
<section id="history" class="reveal py-36 px-6 bg-[#020204] border-t border-white/[0.01] relative">
    <div class="max-w-4xl mx-auto font-medium">
        <div class="text-center mb-24">
            <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Lintasan Karir</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">Riwayat Akademik</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
        </div>

        {{-- Minimalist Vertical Timeline --}}
        <div class="timeline-container space-y-12">
            @foreach($profile->education as $edu)
                @php
                    $cleanYear = trim($edu['year']);
                    if ($cleanYear === 'FSTIK' || strtolower($cleanYear) === 'mahasiswa' || strtolower($cleanYear) === 'aktif') {
                        $cleanYear = 'Mahasiswa';
                    } elseif ($cleanYear === '—' || $cleanYear === '--' || empty($cleanYear)) {
                        $cleanYear = 'Alumni';
                    }
                @endphp
                <div class="timeline-item relative pl-8 sm:pl-12">
                    <div class="timeline-dot"></div>
                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-2 sm:gap-6 items-start">
                        <div class="sm:col-span-3">
                            <span class="text-[9px] text-zinc-500 font-mono tracking-widest uppercase font-black bg-white/[0.01] border border-white/5 px-3 py-1.5 rounded">{{ $cleanYear }}</span>
                        </div>
                        <div class="sm:col-span-9">
                            <h3 class="text-sm sm:text-base font-extrabold text-white mb-2">{{ $edu['school'] }}</h3>
                            <p class="text-xs text-[#d4af37] tracking-wider uppercase font-semibold">
                                {{ $edu['level'] }}
                                @if(str_contains($edu['school'], 'Bina Bangsa Getsempena'))
                                    — FSTIK Prodi Ilmu Komputer
                                @endif
                            </p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($profile?->organizations)
        <div class="text-center mt-36 mb-24">
            <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Kontribusi</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">Pengalaman Organisasi</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
            @foreach($profile->organizations as $org)
                @php $isHighlight = ($org['highlight'] ?? false); @endphp
                <div class="glass-premium p-8 flex items-start gap-5 hover:border-[#d4af37]/25 transition-all duration-500 group {{ $isHighlight ? 'border-[#d4af37]/20 bg-[#d4af37]/[0.005]' : 'border-white/[0.02] bg-zinc-950/20' }} shadow-xl">
                    <div class="w-10 h-10 rounded-xl flex items-center justify-center shrink-0 transition-all duration-500 {{ $isHighlight ? 'bg-[#d4af37]/10 border border-[#d4af37]/20 text-[#d4af37]' : 'bg-white/[0.01] border border-white/5 group-hover:bg-[#d4af37]/10 group-hover:border-[#d4af37]/20' }}">
                        {{-- Minimal badge icon --}}
                        <svg class="w-5 h-5 {{ $isHighlight ? 'text-[#d4af37]' : 'text-zinc-600 group-hover:text-[#d4af37]' }}" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.597 18.722a12.583 12.583 0 001.966-3.07C21.218 12.215 22 8.829 22 6c0-.98-.18-1.917-.51-2.785a1.411 1.411 0 00-1.022-.98C17.643 1.762 14.88 1.5 12 1.5s-5.643.262-8.468.735a1.411 1.411 0 00-1.022.98C2.18 4.083 2 5.02 2 6c0 2.83.781 6.216 2.437 9.652a12.58 12.58 0 001.966 3.07m11.194-11.194L12 12m0 0L7.806 7.806M12 12l4.194 4.194M12 12l-4.194 4.194" /></svg>
                    </div>
                    <div class="min-w-0">
                        <h3 class="text-sm font-extrabold leading-snug {{ $isHighlight ? 'text-[#d4af37]' : 'text-white group-hover:text-[#d4af37]' }} transition-colors duration-500">{{ $org['role'] }}</h3>
                        <p class="text-xs text-zinc-500 mt-2 leading-relaxed tracking-wide font-semibold">{{ $org['org'] }}</p>
                    </div>
                </div>
            @endforeach
        </div>
        @endif
    </div>
</section>
@endif

{{-- CONTACT SECTION (Premium inputs & clean UI) --}}
<section id="contact" class="reveal py-36 px-6 bg-[#020204] border-t border-white/[0.01] relative">
    <div class="max-w-lg mx-auto font-medium">
        <div class="text-center mb-20">
            <span class="inline-block text-[9px] font-extrabold text-[#d4af37] bg-white/[0.01] border border-[#d4af37]/15 px-5 py-3 rounded-full tracking-[0.25em] uppercase mb-5">Contact</span>
            <h2 class="text-3xl sm:text-5xl font-black text-white tracking-tight mb-4 font-luxury-header uppercase">Let's Connect</h2>
            <div class="w-16 h-[2px] bg-gradient-to-r from-transparent via-[#d4af37] to-transparent mx-auto mb-6"></div>
            <p class="text-zinc-500 text-xs sm:text-sm font-semibold tracking-wide">Hubungi saya melalui form di bawah atau email langsung ke <a href="mailto:{{ $emailAddress }}" class="text-[#d4af37] hover:underline">{{ $emailAddress }}</a></p>
        </div>

        @if(session('success'))
            <div class="mb-10 bg-emerald-500/5 border border-emerald-500/15 text-emerald-400 px-6 py-6 rounded-2xl text-xs sm:text-sm text-center font-bold tracking-wide shadow-2xl">{{ session('success') }}</div>
        @endif

        <form action="{{ route('portfolio.contact') }}" method="POST" class="glass-premium p-8 sm:p-12 space-y-6 shadow-3xl relative overflow-hidden bg-zinc-950/20 border border-white/[0.02]">
            <div class="absolute top-0 inset-x-0 h-px bg-gradient-to-r from-transparent via-[#d4af37]/25 to-transparent"></div>
            @csrf
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">
                <div>
                    <label class="block text-[8px] font-bold text-zinc-500 uppercase tracking-[0.25em] mb-2.5">Nama Lengkap *</label>
                    <input type="text" name="name" value="{{ old('name') }}" required placeholder="Nama Anda" class="input-premium">
                    @error('name')<p class="text-red-400 text-[10px] mt-2 font-bold">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="block text-[8px] font-bold text-zinc-500 uppercase tracking-[0.25em] mb-2.5">Email *</label>
                    <input type="email" name="email" value="{{ old('email') }}" required placeholder="email@example.com" class="input-premium">
                    @error('email')<p class="text-red-400 text-[10px] mt-2 font-bold">{{ $message }}</p>@enderror
                </div>
            </div>
            <div>
                <label class="block text-[8px] font-bold text-zinc-500 uppercase tracking-[0.25em] mb-2.5">Subjek</label>
                <input type="text" name="subject" value="{{ old('subject') }}" placeholder="Topik diskusi" class="input-premium">
            </div>
            <div>
                <label class="block text-[8px] font-bold text-zinc-500 uppercase tracking-[0.25em] mb-2.5">Pesan Anda *</label>
                <textarea name="message" rows="5" required placeholder="Tulis rencana rekayasa atau penawaran kerja sama..." class="input-premium resize-none">{{ old('message') }}</textarea>
                @error('message')<p class="text-red-400 text-[10px] mt-2 font-bold">{{ $message }}</p>@enderror
            </div>
            <button type="submit" class="w-full bg-[#d4af37] hover:bg-[#e6c87a] text-black font-extrabold rounded-xl py-4.5 text-[9px] tracking-[0.25em] uppercase transition-all active:scale-[0.98] shadow-xl shadow-[#d4af37]/5 mt-4">
                Kirim Pesan
            </button>
        </form>
    </div>
</section>

{{-- FOOTER --}}
<footer class="border-t border-white/[0.01] py-20 px-6 bg-[#010102] relative">
    <div class="max-w-6xl mx-auto flex flex-col sm:flex-row items-center justify-between gap-8">
        <div class="flex items-center gap-6">
            @if($githubPrimaryUrl)
                <a href="{{ $githubPrimaryUrl }}" target="_blank" rel="noopener" class="text-zinc-600 hover:text-[#d4af37] transition-colors duration-300 p-1" title="GitHub Utama">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
            @endif
            @if($githubSecondaryUrl)
                <a href="{{ $githubSecondaryUrl }}" target="_blank" rel="noopener" class="text-zinc-600 hover:text-[#d4af37] transition-colors duration-300 p-1" title="GitHub Kedua">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 0c-6.626 0-12 5.373-12 12 0 5.302 3.438 9.8 8.207 11.387.599.111.793-.261.793-.577v-2.234c-3.338.726-4.033-1.416-4.033-1.416-.546-1.387-1.333-1.756-1.333-1.756-1.089-.745.083-.729.083-.729 1.205.084 1.839 1.237 1.839 1.237 1.07 1.834 2.807 1.304 3.492.997.107-.775.418-1.305.762-1.604-2.665-.305-5.467-1.334-5.467-5.931 0-1.311.469-2.381 1.236-3.221-.124-.303-.535-1.524.117-3.176 0 0 1.008-.322 3.301 1.23.957-.266 1.983-.399 3.003-.404 1.02.005 2.047.138 3.006.404 2.291-1.552 3.297-1.23 3.297-1.23.653 1.653.242 2.874.118 3.176.77.84 1.235 1.911 1.235 3.221 0 4.609-2.807 5.624-5.479 5.921.43.372.823 1.102.823 2.222v3.293c0 .319.192.694.801.576 4.765-1.589 8.199-6.086 8.199-11.386 0-6.627-5.373-12-12-12z"/></svg>
                </a>
            @endif
            @if($linkedinUrl)
                <a href="{{ $linkedinUrl }}" target="_blank" rel="noopener" class="text-zinc-600 hover:text-[#d4af37] transition-colors duration-300 p-1" title="LinkedIn Profile">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M20.447 20.452h-3.554v-5.569c0-1.328-.027-3.037-1.852-3.037-1.853 0-2.136 1.445-2.136 2.939v5.667H9.351V9h3.414v1.561h.046c.477-.9 1.637-1.85 3.37-1.85 3.601 0 4.267 2.37 4.267 5.455v6.286zM5.337 7.433c-1.144 0-2.063-.926-2.063-2.065 0-1.138.92-2.063 2.063-2.063 1.14 0 2.064.925 2.064 2.063 0 1.139-.925 2.065-2.064 2.065zm1.782 13.019H3.555V9h3.564v11.452zM22.225 0H1.771C.792 0 0 .774 0 1.729v20.542C0 23.227.792 24 1.771 24h20.451C23.2 24 24 23.227 24 22.271V1.729C24 .774 23.2 0 22.222 0h.003z"/></svg>
                </a>
            @endif
            @if($instagramUrl)
                <a href="{{ $instagramUrl }}" target="_blank" rel="noopener" class="text-zinc-600 hover:text-[#d4af37] transition-colors duration-300 p-1" title="Instagram Profile">
                    <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 24 24"><path d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zM12 0C8.741 0 8.333.014 7.053.072 2.695.272.273 2.69.073 7.051.014 8.333 0 8.741 0 12c0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98C15.668.014 15.259 0 12 0zm0 5.838a6.162 6.162 0 1 0 0 12.324 6.162 6.162 0 0 0 0-12.324zM12 16a4 4 0 1 1 0-8 4 4 0 0 1 0 8zm6.406-11.845a1.44 1.44 0 1 0 0 2.881 1.44 1.44 0 0 0 0-2.881z"/></svg>
                </a>
            @endif
            @if($emailAddress)
                <a href="mailto:{{ $emailAddress }}" class="text-zinc-600 hover:text-[#d4af37] transition-colors duration-300 p-1" title="Email Direct">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21.75 6.75v10.5a2.25 2.25 0 01-2.25 2.25h-15a2.25 2.25 0 01-2.25-2.25V6.75m19.5 0A2.25 2.25 0 0019.5 4.5h-15a2.25 2.25 0 00-2.25 2.25m19.5 0v.243a2.25 2.25 0 01-1.07 1.916l-7.5 4.615a2.25 2.25 0 01-2.36 0L3.32 8.91a2.25 2.25 0 01-1.07-1.916V6.75" /></svg>
                </a>
            @endif
        </div>
        <p class="text-[9px] text-zinc-700 font-extrabold uppercase tracking-[0.25em]">&copy; {{ date('Y') }} {{ $profile?->full_name ?? 'Gempur Budi Anarki' }} • Architectural Integrity</p>
    </div>
</footer>
@endsection
