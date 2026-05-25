<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="theme-color" content="#9333EA">
    <title>@yield('title', 'AutomateBolt — The Revenue CRM Built for Modern Teams')</title>
    <meta name="description" content="@yield('description', 'AutomateBolt is the unified CRM that automates pipeline, ignites customer relationships, and turns scattered sales data into real revenue — for teams that refuse to slow down.')">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Sora:wght@400;500;600;700;800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">

    <link rel="stylesheet" href="{{ asset('css/site.css') }}">

    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('images/brands/favicon.png') }}">
    <link rel="icon" type="image/png" sizes="16x16" href="{{ asset('images/brands/favicon.png') }}">
    <link rel="apple-touch-icon" sizes="180x180" href="{{ asset('images/brands/favicon.png') }}">
    <link rel="shortcut icon" href="{{ asset('images/brands/favicon.png') }}">
</head>
<body>

@include('partials.header')

<main>
    @yield('content')
</main>

@include('partials.footer')

<script>
    // Mobile nav toggle
    document.addEventListener('DOMContentLoaded', function () {
        var toggle = document.querySelector('.nav-toggle');
        var nav = document.querySelector('.site-header .nav');
        if (toggle && nav) {
            toggle.addEventListener('click', function () {
                nav.classList.toggle('nav-mobile-open');
            });
        }
    });
</script>
</body>
</html>
