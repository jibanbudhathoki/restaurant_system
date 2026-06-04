@props([
    'variant' => 'primary',
    'size' => 'md',
    'href' => null,
])

@php
    $baseClasses = 'inline-flex items-center justify-center font-medium transition-all duration-200 rounded-full focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-orange-500';
    
    $variants = [
        'primary' => 'bg-orange-600 text-white hover:bg-orange-700 shadow-lg shadow-orange-900/20',
        'outline' => 'border-2 border-zinc-700 text-zinc-100 hover:bg-zinc-800 hover:border-zinc-600',
        'ghost' => 'text-zinc-400 hover:text-zinc-100 hover:bg-zinc-800/50',
    ];

    $sizes = [
        'sm' => 'px-4 py-1.5 text-sm',
        'md' => 'px-8 py-3 text-base',
        'lg' => 'px-10 py-4 text-lg',
    ];

    $classes = $baseClasses . ' ' . $variants[$variant] . ' ' . $sizes[$size];
@endphp

@if($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
