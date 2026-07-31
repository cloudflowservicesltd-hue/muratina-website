<!DOCTYPE html>
<html lang="en">
<head>
    @include('partials.seo')
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>[x-cloak]{display:none!important}</style>
    @stack('head')
</head>
<body class="min-h-screen antialiased">

    @include('partials.header')

    <main>
        @yield('content')
    </main>

    @include('partials.footer')
    @include('partials.floating-whatsapp')
    @include('partials.age-gate')

    @stack('scripts')
</body>
</html>
