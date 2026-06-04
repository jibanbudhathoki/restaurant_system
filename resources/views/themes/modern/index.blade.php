<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO & Page Title -->
    <title>{{ $restaurant->settings->meta_title ?? $restaurant->name . ' - Fine Dining' }}</title>
    <meta name="description" content="{{ $restaurant->settings->meta_description ?? $restaurant->settings->site_description }}">

    <!-- Favicon -->
    @if($restaurant->settings->favicon)
        <link rel="icon" type="image/png" href="{{ Storage::url($restaurant->settings->favicon) }}">
    @endif

    <!-- Open Graph / Social Media -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $restaurant->settings->meta_title ?? $restaurant->name }}">
    <meta property="og:description" content="{{ $restaurant->settings->meta_description ?? $restaurant->settings->site_description }}">
    @if($restaurant->settings->social_sharing_image)
        <meta property="og:image" content="{{ Storage::url($restaurant->settings->social_sharing_image) }}">
    @endif

    <!-- Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif { font-family: 'Playfair Display', serif; }
        .primary-accent { color: {{ $restaurant->settings->primary_color ?? '#D11218' }}; }
        .bg-primary-accent { background-color: {{ $restaurant->settings->primary_color ?? '#D11218' }}; }
    </style>

    <!-- Tracking Codes -->
    @if($restaurant->settings->google_analytics_code)
        {!! $restaurant->settings->google_analytics_code !!}
    @endif

    @if($restaurant->settings->meta_pixel_code)
        {!! $restaurant->settings->meta_pixel_code !!}
    @endif
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-red-100">
    @include('themes.modern.components.navbar')

    @include('themes.modern.components.header')
    
    <main>
        @include('themes.modern.components.menu')
    </main>

    @include('themes.modern.components.footer')
</body>
</html>
