@props(['article'])

<article class="bg-white border border-stone-200 rounded-lg overflow-hidden hover:shadow-md transition">
    <div class="p-5">
        @if($article->category)
            <a href="{{ route('categories.show', $article->category) }}" class="text-xs uppercase tracking-wide text-emerald-700 font-semibold">
                {{ $article->category->name }}
            </a>
        @endif
        <h3 class="mt-2 text-lg font-bold leading-snug">
            <a href="{{ route('articles.show', $article) }}" class="hover:text-emerald-700">{{ $article->title }}</a>
        </h3>
        @if($article->excerpt)
            <p class="mt-2 text-sm text-stone-600 line-clamp-3">{{ $article->excerpt }}</p>
        @endif
        <div class="mt-3 text-xs text-stone-500 flex gap-2">
            <span>{{ $article->author?->name }}</span>
            <span>&middot;</span>
            <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ $article->published_at?->format('d M Y') }}</time>
        </div>
    </div>
</article>
