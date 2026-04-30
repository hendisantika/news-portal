@extends('layouts.app')

@section('title', $article->seo_title ?: $article->title)
@section('meta_description', $article->seo_description ?: $article->excerpt)
@section('og_title', $article->title)
@section('og_description', $article->excerpt)

@php
    $palette = ['from-slate-700 to-slate-900', 'from-blue-700 to-slate-900', 'from-emerald-700 to-slate-900', 'from-amber-700 to-slate-900', 'from-rose-700 to-slate-900', 'from-indigo-700 to-slate-900'];
    $bg = $palette[($article->category_id ?? 0) % count($palette)];
@endphp

@section('content')
    <div class="grid lg:grid-cols-3 gap-10">
        <article class="lg:col-span-2 bg-white border border-slate-200 rounded overflow-hidden">
            <div class="aspect-[16/9] bg-gradient-to-br {{ $bg }}"></div>

            <div class="p-6 md:p-10">
                <nav class="text-xs text-slate-500 mb-3 flex gap-2 capitalize">
                    <a href="{{ route('home') }}" class="hover:text-amber-700">Beranda</a>
                    <span>/</span>
                    @if($article->category)
                        <a href="{{ route('categories.show', $article->category) }}" class="hover:text-amber-700">{{ $article->category->name }}</a>
                    @endif
                </nav>

                @if($article->category)
                    <span class="bg-amber-500 text-slate-900 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded inline-block">
                        {{ $article->category->name }}
                    </span>
                @endif

                <h1 class="mt-3 text-3xl md:text-4xl font-extrabold leading-tight text-slate-900">{{ $article->title }}</h1>

                <div class="mt-4 pb-4 border-b border-slate-200 text-sm text-slate-500 flex flex-wrap items-center gap-2 capitalize">
                    <span class="font-semibold text-slate-700">{{ $article->author?->name }}</span>
                    <span>&bull;</span>
                    <time datetime="{{ $article->published_at?->toIso8601String() }}">
                        {{ $article->published_at?->translatedFormat('l, d F Y H:i') }}
                    </time>
                    <span>&bull;</span>
                    <span>{{ number_format($article->views_count) }} dibaca</span>
                </div>

                @if($article->excerpt)
                    <p class="mt-6 text-lg text-slate-700 leading-relaxed font-medium">{{ $article->excerpt }}</p>
                @endif

                <div class="mt-6 prose prose-slate max-w-none prose-headings:font-bold prose-a:text-amber-700">
                    {!! $article->body !!}
                </div>

                @if($article->tags->isNotEmpty())
                    <div class="mt-8 pt-6 border-t border-slate-200 flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="px-3 py-1 text-xs bg-slate-100 hover:bg-amber-50 text-slate-700 hover:text-amber-700 rounded-full font-medium">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        <aside class="space-y-8">
            @if($related->isNotEmpty())
                <section class="bg-white border border-slate-200 rounded overflow-hidden">
                    <div class="bg-slate-900 text-white px-4 py-3">
                        <h3 class="text-sm font-bold uppercase tracking-wider">Artikel Terkait</h3>
                    </div>
                    <div class="divide-y divide-slate-200">
                        @foreach($related as $rel)
                            @php($rbg = $palette[($rel->category_id ?? 0) % count($palette)])
                            <a href="{{ route('articles.show', $rel) }}" class="flex gap-3 p-4 hover:bg-slate-50 group">
                                <div class="w-20 aspect-square shrink-0 rounded bg-gradient-to-br {{ $rbg }}"></div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold leading-snug text-slate-900 group-hover:text-amber-700 line-clamp-3">{{ $rel->title }}</h4>
                                    <time class="text-[11px] text-slate-500 capitalize block mt-1">{{ $rel->published_at?->translatedFormat('d F Y') }}</time>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </aside>
    </div>
@endsection
