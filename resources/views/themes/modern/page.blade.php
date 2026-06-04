<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    
    <!-- SEO & Page Title -->
    <title>{{ $page->meta_title ?? $page->title . ' | ' . $restaurant->name }}</title>
    <meta name="description" content="{{ $page->meta_description ?? $restaurant->settings->meta_description }}">

    <!-- Favicon -->
    @if($restaurant->settings->favicon)
        <link rel="icon" type="image/png" href="{{ Storage::url($restaurant->settings->favicon) }}">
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
        
        .prose h2 { font-family: 'Playfair Display', serif; font-size: 2rem; margin-top: 2rem; margin-bottom: 1rem; }
        .prose p { margin-bottom: 1.5rem; color: #64748b; line-height: 1.8; }
    </style>
</head>
<body class="bg-white text-slate-900 antialiased selection:bg-red-100">
    @include('themes.modern.components.navbar')

    <header class="bg-slate-50 py-24 px-6 border-b border-slate-100">
        <div class="max-w-4xl mx-auto text-center">
            <h1 class="font-serif text-5xl md:text-6xl font-bold text-slate-900 mb-4 italic">{{ $page->title }}</h1>
            <div class="h-1 w-20 bg-primary-accent mx-auto"></div>
        </div>
    </header>
    
    <main class="py-24 px-6">
        <div class="max-w-4xl mx-auto prose prose-slate prose-lg">
            {!! $page->content !!}
        </div>
    </main>

    @include('themes.modern.components.footer')
</body>
</html>
