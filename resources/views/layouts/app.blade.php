<!DOCTYPE html>
<html lang="fr">

<head>
    <meta charset="UTF-8">
    <title>@yield('title')</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script>
        // Anti-flash : Appliquer l'état de la sidebar avant le rendu
        if (localStorage.getItem("sidebarCollapsed") === "yes") {
            document.documentElement.classList.add("sidebar-collapsed");
        }
    </script>
    @Vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('css/app.css') }}">
    <script src="{{ asset('js/app.js') }}"></script>
    <!-- Chart.js pour les graphiques -->
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    @stack('styles')
</head>

<body style="min-height: 120vh; margin: 0; padding: 0;">
    <div id="preloader">
        <div class="pro-spinner"></div>
    </div>
    @include('components.navbar')
    @include('components.sidebar')
    <main class="content">
        @yield('content')
    </main>
    @include('components.footer')
    {{-- @stack('scripts') --}}
</body>

</html>
