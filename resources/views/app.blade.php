<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Asset Mahulu</title>

    <!-- Favicon & PWA Icons -->
    <!-- Pastikan file-file ini ada di folder public/ Anda -->
    <link rel="icon" href="/favicon.ico">
    <link rel="apple-touch-icon" href="/apple-touch-icon.png" sizes="180x180">
    <link rel="mask-icon" href="/masked-icon.svg" color="#005b96">
    <meta name="theme-color" content="#005b96">

    <!-- Vite Directive untuk memuat aset -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="antialiased bg-gray-50 text-gray-800">
    <div id="app"></div>
</body>
</html>
