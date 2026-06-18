<!DOCTYPE html>
<html lang="id" class="dark scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name'))</title>
    <meta name="description" content="@yield('description', 'Personal Portfolio')">
    <meta name="theme-color" content="#030305">
    <meta property="og:title" content="@yield('title', config('app.name'))">
    <meta property="og:description" content="@yield('description', '')">
    <meta property="og:type" content="website">
    @yield('og-image')
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">
    
    {{-- Luxurious Google Fonts Combination --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700;800;900&family=Outfit:wght@300;400;500;600;700;800;900&family=Plus+Jakarta+Sans:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        /* Luxury Typographic System */
        .font-luxury-header {
            font-family: 'Cinzel', serif !important;
            letter-spacing: 0.08em;
        }
        h1, h2, h3, h4, .font-display {
            font-family: 'Outfit', sans-serif !important;
        }
        body, p, span, a, label, input, textarea, select {
            font-family: 'Plus Jakarta Sans', sans-serif !important;
        }
    </style>
</head>
<body class="bg-[#030305] text-zinc-300 antialiased selection:bg-amber-500/20 selection:text-amber-400 overflow-x-hidden">
    {{-- High-end Custom Cursor Glow --}}
    <div id="cursor-glow" class="fixed w-[400px] h-[400px] bg-amber-500/[0.015] rounded-full blur-[120px] pointer-events-none -translate-x-1/2 -translate-y-1/2 z-0 hidden md:block transition-all duration-300"></div>

    {{-- Preloader --}}
    <div id="preloader" class="fixed inset-0 z-[999] bg-[#030305] flex items-center justify-center">
        <div class="relative w-20 h-20 flex items-center justify-center">
            <div class="absolute inset-0 rounded-full border border-zinc-800 border-t-[#d4af37] animate-spin"></div>
            <span class="font-luxury-header text-[#d4af37] text-xl font-bold tracking-widest animate-pulse">G</span>
        </div>
    </div>

    {{-- Main Body --}}
    @yield('body')

    {{-- Back to Top Button --}}
    <button id="btt" onclick="scrollTo({top:0,behavior:'smooth'})" class="fixed bottom-6 right-6 z-40 w-12 h-12 bg-zinc-950/90 border border-zinc-900 hover:border-amber-500/40 text-amber-500 rounded-xl flex items-center justify-center opacity-0 pointer-events-none transition-all duration-500 hover:bg-amber-500 hover:text-black shadow-2xl">
        <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"/></svg>
    </button>

    <script>
        // Interactive cursor glow tracer
        document.addEventListener('mousemove', (e) => {
            const glow = document.getElementById('cursor-glow');
            if (glow) {
                glow.style.left = e.clientX + 'px';
                glow.style.top = e.clientY + 'px';
            }
        });
    </script>
</body>
</html>
