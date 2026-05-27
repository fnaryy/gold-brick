<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    <title>@yield('title', config('app.name', 'COLD Bricks'))</title>

    <link rel="icon" type="image/png" href="{{ asset('img/logogold.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/logogold.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
{{-- Body background uses fon.png (Gold Brick brick pattern) on top of a soft blue-gray tint.
     `bg-fixed bg-cover bg-no-repeat` renders a single tile pinned to the viewport — no tile seams. --}}
<body class="text-gb-ink font-sans antialiased min-h-screen bg-gb-bg bg-gb-fon bg-no-repeat bg-cover bg-center bg-fixed">
    @include('site.partials.toast')

    <main>
        @yield('content')
    </main>

    <footer class="mt-24 border-t border-white/60 bg-white/70 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-10 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gb-mute">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logogold.png') }}" alt="COLD Bricks" class="w-9 h-9 rounded-lg shadow-sm">
                <span class="font-semibold tracking-wide text-gb-ink">COLD Bricks</span>
            </div>
            <div>© {{ now()->year }} Музей конструктора и образовательная экосистема для детей</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
