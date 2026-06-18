<!DOCTYPE html>
<html lang="id" class="dark">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Login') — Admin Panel</title>
    <link rel="icon" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>⚡</text></svg>">
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-zinc-950 text-zinc-100 antialiased font-sans flex items-center justify-center min-h-screen relative overflow-hidden">
    {{-- Decorative Background Glows --}}
    <div class="absolute top-1/4 left-1/4 w-[350px] h-[350px] bg-amber-500/[0.015] rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute bottom-1/4 right-1/4 w-[350px] h-[350px] bg-amber-500/[0.015] rounded-full blur-[120px] pointer-events-none"></div>
    <div class="absolute inset-0 dot-grid opacity-60 pointer-events-none"></div>

    <div class="w-full max-w-md px-6 relative z-10">
        @yield('content')
    </div>
</body>
</html>
