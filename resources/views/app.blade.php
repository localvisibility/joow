<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
<script>(function(){var s=@json(str_starts_with($page['component'] ?? '', 'Public/') ? 'site' : 'app'),k=s==='app'?'joow-theme-app':'joow-theme',v=null;try{v=localStorage.getItem(k)}catch(e){}document.documentElement.dataset.themeScope=s;if((v||(s==='app'?'light':'dark'))==='light')document.documentElement.classList.add('light')})()</script>
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">
        @include('partials.gtag')

        <title inertia>{{ config('app.name', 'Laravel') }}</title>

        <!-- Identité -->
        <link rel="icon" href="/favicon.svg" type="image/svg+xml">
        <link rel="icon" href="/favicon.ico" sizes="32x32">
        <link rel="apple-touch-icon" href="/apple-touch-icon.png">
        <link rel="manifest" href="/manifest.json">
        <meta name="theme-color" content="#020617">
        <meta name="description" content="Joow crée le site professionnel de votre établissement en 90 secondes : textes, photos, avis, réservation. Design premium, sans compte.">
        <meta property="og:type" content="website">
        <meta property="og:site_name" content="Joow">
        <meta property="og:title" content="Joow — Votre site pro en 90 secondes">
        <meta property="og:description" content="Cherchez votre établissement : Joow génère un site complet et premium, prêt à publier.">
        <meta property="og:image" content="{{ url('/og.png') }}">
        <meta name="twitter:card" content="summary_large_image">

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @routes
        @vite(['resources/js/app.js', "resources/js/Pages/{$page['component']}.vue"])
        @inertiaHead
    </head>
    <body class="font-sans antialiased">
        @inertia
    </body>
</html>
