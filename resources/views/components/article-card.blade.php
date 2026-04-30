@props(['article', 'compact' => false])

@php
    $palette = ['from-emerald-700 to-emerald-950', 'from-teal-700 to-emerald-950', 'from-amber-700 to-emerald-950', 'from-rose-700 to-emerald-950', 'from-indigo-700 to-emerald-950', 'from-cyan-700 to-emerald-950'];
    $bg = $palette[($article->category_id ?? 0) % count($palette)];
@endphp

<article class="group bg-white border border-amber-200/60 rounded-lg overflow-hidden hover:shadow-lg hover:border-amber-400 transition">
    <a href="{{ route('articles.show', $article) }}" class="block">
        <div class="aspect-[16/9] bg-gradient-to-br {{ $bg }} relative overflow-hidden">
            <div class="absolute inset-0 pattern-bg opacity-25"></div>
            <div class="absolute inset-0 flex items-end p-3">
                @if($article->category)
                    <span class="bg-amber-400 text-emerald-950 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded flex items-center gap-1">
                        <x-ornament type="star" class="w-3 h-3" />
                        {{ $article->category->name }}
                    </span>
                @endif
            </div>
        </div>
    </a>
    <div class="p-4 {{ $compact ? 'space-y-1' : 'space-y-2' }} relative">
        {{-- subtle decorative gold line under image --}}
        <span class="absolute top-0 left-4 right-4 h-0.5 bg-gradient-to-r from-transparent via-amber-400/60 to-transparent"></span>
        <h3 class="{{ $compact ? 'text-base' : 'text-lg' }} font-bold leading-snug">
            <a href="{{ route('articles.show', $article) }}" class="text-emerald-950 group-hover:text-amber-700">{{ $article->title }}</a>
        </h3>
        @unless($compact)
            @if($article->excerpt)
                <p class="text-sm text-stone-600 line-clamp-2">{{ $article->excerpt }}</p>
            @endif
        @endunless
        <div class="text-xs text-stone-500 flex items-center gap-2">
            <span>{{ $article->author?->name }}</span>
            <span>&bull;</span>
            <time datetime="{{ $article->published_at?->toIso8601String() }}" class="capitalize">
                {{ $article->published_at?->translatedFormat('d F Y') }}
            </time>
        </div>
    </div>
</article>
