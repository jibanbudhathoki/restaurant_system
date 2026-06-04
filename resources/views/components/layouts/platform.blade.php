<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $platformSettings = \App\Models\PlatformSetting::get();
    @endphp
    <title>{{ $title ?? ($platformSettings->site_name . ' | ' . ($platformSettings->site_title_suffix ?? 'Best Restaurant Management Software in Nepal')) }}</title>
    @if($platformSettings->favicon)
        <link rel="icon" type="image/x-icon" href="{{ Storage::url($platformSettings->favicon) }}">
    @endif
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&family=Playfair+Display:ital,wght@0,400..900;1,400..900&family=Poppins:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        body { font-family: 'Inter', sans-serif; }
        .font-serif-premium { font-family: 'Playfair Display', serif; }
    </style>
    <!-- Alpine.js -->
    <script defer src="https://cdn.jsdelivr.net/npm/@alpinejs/collapse@3.x.x/dist/cdn.min.js"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-red-100 selection:text-[#D11218]">
    
    @if(!isset($hideNavbar) || !$hideNavbar)
        <x-navigation.navbar />
    @endif

    <main>
        {{ $slot }}
    </main>

    @if(!isset($hideFooter) || !$hideFooter)
        <x-navigation.footer />
    @endif

</body>
</html>
