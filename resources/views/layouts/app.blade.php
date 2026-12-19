<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>
        @yield('title', $siteSettings['general.seo_title'] ?? 'GrowPec - Discover Top Colleges & Online Degrees in India')
    </title>
    <meta name="description" content="@yield('meta_description', $siteSettings['general.site_description'] ?? '')">
    @if(!empty($siteSettings['general.site_keywords']))
        <meta name="keywords" content="{{ $siteSettings['general.site_keywords'] }}">
    @endif
    <meta property="og:type" content="website">
    <meta property="og:site_name" content="{{ $siteSettings['general.site_name'] ?? 'GrowPec' }}">
    <meta property="og:title" content="@yield('title', $siteSettings['general.seo_title'] ?? 'GrowPec')">
    <meta property="og:description"
        content="@yield('meta_description', $siteSettings['general.site_description'] ?? '')">
    <meta name="twitter:card" content="summary">
    <meta name="twitter:title" content="@yield('title', $siteSettings['general.seo_title'] ?? 'GrowPec')">
    <meta name="twitter:description"
        content="@yield('meta_description', $siteSettings['general.site_description'] ?? '')">

    <!-- Bootstrap 5 CSS & Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">

    @vite(['resources/css/layout.css', 'resources/js/layout.js'])
    @stack('styles')
</head>

<body>
    @include('layouts.partials.header')

    <!-- Main Page Content -->
    <main>
        @yield('content')
    </main>

    @include('layouts.partials.footer')
    @include('layouts.partials.consultancy-modal')
    @include('layouts.partials.compare-dock')

    <!-- Bootstrap 5 JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>

    @stack('scripts')
</body>

</html>
