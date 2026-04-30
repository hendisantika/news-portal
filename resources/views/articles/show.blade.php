@extends('layouts.app')

@section('title', $article->seo_title ?: $article->title)
@section('meta_description', $article->seo_description ?: $article->excerpt)
@section('og_title', $article->title)
@section('og_description', $article->excerpt)

@section('content')
    <article class="max-w-3xl mx-auto bg-white border border-stone-200 rounded-lg p-8">
        @if($article->category)
            <a href="{{ route('categories.show', $article->category) }}" class="text-xs uppercase tracking-wide text-emerald-700 font-semibold">
                {{ $article->category->name }}
            </a>
        @endif

        <h1 class="mt-2 text-3xl md:text-4xl font-bold leading-tight">{{ $article->title }}</h1>

        <div class="mt-4 text-sm text-stone-500 flex gap-2">
            <span>{{ $article->author?->name }}</span>
            <span>&middot;</span>
            <time datetime="{{ $article->published_at?->toIso8601String() }}">{{ $article->published_at?->format('d M Y H:i') }}</time>
            <span>&middot;</span>
            <span>{{ number_format($article->views_count) }} views</span>
        </div>

        @if($article->excerpt)
            <p class="mt-6 text-lg text-stone-700 leading-relaxed">{{ $article->excerpt }}</p>
        @endif

        <div class="mt-6 prose prose-stone max-w-none">
            {!! $article->body !!}
        </div>

        @if($article->tags->isNotEmpty())
            <div class="mt-8 pt-6 border-t border-stone-200 flex flex-wrap gap-2">
                @foreach($article->tags as $tag)
                    <a href="{{ route('tags.show', $tag) }}" class="px-3 py-1 text-xs bg-stone-100 hover:bg-emerald-50 hover:text-emerald-700 rounded-full">
                        #{{ $tag->name }}
                    </a>
                @endforeach
            </div>
        @endif
    </article>

    @if($related->isNotEmpty())
        <section class="max-w-3xl mx-auto mt-12">
            <h2 class="text-xs uppercase tracking-wide text-emerald-700 font-semibold mb-3">Artikel terkait</h2>
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($related as $rel)
                    <x-article-card :article="$rel" />
                @endforeach
            </div>
        </section>
    @endif
@endsection
