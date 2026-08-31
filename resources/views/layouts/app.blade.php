<!DOCTYPE html>
<html lang="ru">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">

    {{-- Подтверждение прав в поисковых системах --}}
    <meta name="google-site-verification" content="iku8kh5i24gRA_d6dH2bgUnkOjSMuss0y_WPJygvv1I" />
    <meta name="yandex-verification" content="0880383ab5df6c85" />

    <title>@yield('title', config('app.name', 'Голд Брикс'))</title>

    <link rel="icon" type="image/png" href="{{ asset('img/kubik.png') }}">
    <link rel="apple-touch-icon" href="{{ asset('img/kubik.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    {{-- Brand display font "Bounded" — used for headings and the brand name (Tailwind `font-display`).
         Loaded locally from public/fonts via asset() so the URL resolves on the Laravel origin in both
         Vite dev and production. Drop the font file in as public/fonts/Bounded.woff2 (or .ttf). --}}
    <style>
        @font-face {
            font-family: 'Bounded';
            src: url('{{ asset('fonts/Bounded.woff2') }}') format('woff2'),
                 url('{{ asset('fonts/Bounded.ttf') }}') format('truetype');
            font-weight: 100 900;
            font-style: normal;
            font-display: swap;
        }
    </style>

    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @stack('head')
</head>
{{-- Body background uses fon.webp (Gold Brick brick pattern) on top of a soft blue-gray tint.
     `bg-fixed bg-cover bg-no-repeat` renders a single tile pinned to the viewport — no tile seams.
     The image is wired via asset() rather than a Tailwind `bg-gb-fon` utility: in Vite dev the CSS
     is served from the Vite origin (:5173), so an absolute `url('/img/...')` would resolve against
     that origin and 404. asset() emits a full URL on the Laravel origin, working in dev and prod. --}}
<body class="text-gb-ink font-sans antialiased min-h-screen bg-gb-bg bg-no-repeat bg-cover bg-center bg-fixed"
      style="background-image: url('{{ asset('img/fon.webp') }}')">
    @include('site.partials.toast')

    <main>
        @yield('content')
    </main>

    <footer class="mt-24 border-t border-white/60 bg-white/70 backdrop-blur">
        <div class="max-w-6xl mx-auto px-4 py-10 flex flex-col md:flex-row items-center justify-between gap-4 text-sm text-gb-mute">
            <div class="flex items-center gap-3">
                <img src="{{ asset('img/logo-footer.png') }}" alt="Голд Брикс" class="h-9 w-auto">
            </div>
            <div>© {{ now()->year }} Музей конструктора и образовательная экосистема для детей</div>
        </div>
    </footer>

    @stack('scripts')
</body>
</html>
