<!DOCTYPE html>
<html lang="en" class="no-js" data-theme="day">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">

    <title>@yield('title', 'The Book') · {{ config('app.name') }}</title>
    <meta name="description" content="{{ config('app.name') }} (ورّاق) is a book of quotes: read the pages other readers shared, write your own, and keep the ones that inspired you.">
    <meta name="theme-color" content="#0b1426">
    <link rel="icon" href="{{ asset('favicon.svg') }}" type="image/svg+xml">

    {{-- Pick the reading mode before the first paint so the page never flashes (FR-19). --}}
    <script>
        (function () {
            // ?theme=night lets a link open the candlelit version; otherwise the saved or system choice wins.
            var theme = new URLSearchParams(window.location.search).get('theme');
            if (theme !== 'day' && theme !== 'night') {
                try { theme = localStorage.getItem('quoteit-theme'); } catch (error) {}
            }
            if (theme !== 'day' && theme !== 'night') {
                theme = window.matchMedia('(prefers-color-scheme: dark)').matches ? 'night' : 'day';
            }
            document.documentElement.dataset.theme = theme;
            document.documentElement.classList.replace('no-js', 'js');
        })();
    </script>

    {{-- Amiri for the quotes, IBM Plex Sans Arabic for the interface, Cinzel for the cover (NFR-10). --}}
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:ital,wght@0,400;0,700;1,400&family=Cinzel+Decorative:wght@700&family=IBM+Plex+Sans+Arabic:wght@400;500;600;700&display=swap" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>

<body class="min-h-screen font-sans antialiased">
    <x-scene />

    <x-navbar :page="$page ?? ''" />

    @if (session('status'))
        <div class="toast fixed bottom-6 left-1/2 z-50 rounded-full bg-tuwaiq-purple px-5 py-2 text-sm text-white shadow-lg" role="status">
            {{ session('status') }}
        </div>
    @endif

    <main class="@yield('main-class', 'main-center')">
        @yield('content')
    </main>

    <x-table-props />
</body>

</html>
