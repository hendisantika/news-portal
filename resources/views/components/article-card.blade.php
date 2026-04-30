@props(['article', 'compact' => false])

@php
    $palette = ['from-slate-700 to-slate-900', 'from-blue-700 to-slate-900', 'from-emerald-700 to-slate-900', 'from-amber-700 to-slate-900', 'from-rose-700 to-slate-900', 'from-indigo-700 to-slate-900'];
    $bg = $palette[($article->category_id ?? 0) % count($palette)];
@endphp

<article class="group bg-white border border-slate-200 rounded overflow-hidden hover:shadow-lg transition-shadow">
    <a href="{{ route('articles.show', $article) }}" class="block">
        <div class="aspect-[16/9] bg-gradient-to-br {{ $bg }} relative">
            <div class="absolute inset-0 flex items-end p-3">
                @if($article->category)
                    <span class="bg-amber-500 text-slate-900 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded">{{ $article->category->name }}</span>
                @endif
            </div>
        </div>
    </a>
    <div class="p-4 {{ $compact ? 'space-y-1' : 'space-y-2' }}">
        <h3 class="{{ $compact ? 'text-base' : 'text-lg' }} font-bold leading-snug">
            <a href="{{ route('articles.show', $article) }}" class="text-slate-900 group-hover:text-amber-700">{{ $article->title }}</a>
        </h3>
        @unless($compact)
            @if($article->excerpt)
                <p class="text-sm text-slate-600 line-clamp-2">{{ $article->excerpt }}</p>
            @endif
        @endunless
        <div class="text-xs text-slate-500 flex items-center gap-2">
            <span>{{ $article->author?->name }}</span>
            <span>&bull;</span>
            <time datetime="{{ $article->published_at?->toIso8601String() }}" class="capitalize">
                {{ $article->published_at?->translatedFormat('d F Y') }}
            </time>
        </div>
    </div>
</article>
