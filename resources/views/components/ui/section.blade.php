@props([
    'title' => null,
    'subtitle' => null,
    'dark' => false,
    'id' => null,
])

<section @if($id) id="{{ $id }}" @endif {{ $attributes->merge(['class' => 'py-24 px-6 md:px-12 lg:px-24 ' . ($dark ? 'bg-zinc-950' : 'bg-zinc-900/50')]) }}>
    <div class="max-w-7xl mx-auto">
        @if($title || $subtitle)
            <div class="text-center mb-16">
                @if($subtitle)
                    <span class="text-orange-500 font-semibold tracking-widest uppercase text-sm mb-3 block">
                        {{ $subtitle }}
                    </span>
                @endif
                @if($title)
                    <h2 class="text-4xl md:text-5xl font-serif font-bold text-zinc-100">
                        {{ $title }}
                    </h2>
                @endif
                <div class="w-24 h-1 bg-orange-600 mx-auto mt-6"></div>
            </div>
        @endif

        {{ $slot }}
    </div>
</section>
