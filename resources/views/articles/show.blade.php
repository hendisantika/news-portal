@extends('layouts.app')

@section('title', $article->seo_title ?: $article->title)
@section('meta_description', $article->seo_description ?: $article->excerpt)
@section('og_title', $article->title)
@section('og_description', $article->excerpt)

@php
    $palette = ['from-emerald-700 to-emerald-950', 'from-teal-700 to-emerald-950', 'from-amber-700 to-emerald-950', 'from-rose-700 to-emerald-950', 'from-indigo-700 to-emerald-950', 'from-cyan-700 to-emerald-950'];
    $bg = $palette[($article->category_id ?? 0) % count($palette)];
@endphp

@section('content')
    <div class="grid lg:grid-cols-3 gap-10">
        <article class="lg:col-span-2 bg-white border border-amber-200/60 rounded-lg overflow-hidden shadow-sm">
            <div class="aspect-[16/9] bg-gradient-to-br {{ $bg }} relative overflow-hidden">
                <div class="absolute inset-0 pattern-bg opacity-25"></div>
            </div>

            <div class="p-6 md:p-10 relative">
                {{-- decorative top border --}}
                <x-ornament type="divider" class="mb-6 -mt-2" />

                <nav class="text-xs text-stone-500 mb-3 flex gap-2 capitalize">
                    <a href="{{ route('home') }}" class="hover:text-amber-700">Beranda</a>
                    <span>/</span>
                    @if($article->category)
                        <a href="{{ route('categories.show', $article->category) }}" class="hover:text-amber-700">{{ $article->category->name }}</a>
                    @endif
                </nav>

                @if($article->category)
                    <span class="bg-amber-400 text-emerald-950 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded inline-flex items-center gap-1">
                        <x-ornament type="star" class="w-3 h-3" />
                        {{ $article->category->name }}
                    </span>
                @endif

                <h1 class="mt-3 text-3xl md:text-4xl font-extrabold leading-tight text-emerald-950">{{ $article->title }}</h1>

                <div class="mt-4 pb-4 border-b-2 border-dotted border-amber-300/60 text-sm text-stone-500 flex flex-wrap items-center gap-2 capitalize">
                    <span class="font-semibold text-emerald-900">{{ $article->author?->name }}</span>
                    <span>&bull;</span>
                    <time datetime="{{ $article->published_at?->toIso8601String() }}">
                        {{ $article->published_at?->translatedFormat('l, d F Y H:i') }}
                    </time>
                    <span>&bull;</span>
                    <span>{{ number_format($article->views_count) }} dibaca</span>
                </div>

                {{-- Bismillah opener --}}
                <div class="text-center my-6">
                    <span class="font-arabic text-2xl text-emerald-800">بِسْمِ اللهِ الرَّحْمَنِ الرَّحِيْمِ</span>
                </div>

                @if($article->excerpt)
                    <p class="text-lg text-stone-700 leading-relaxed font-medium border-l-4 border-amber-400 pl-4">{{ $article->excerpt }}</p>
                @endif

                <div class="mt-6 prose prose-stone max-w-none prose-headings:font-bold prose-headings:text-emerald-900 prose-a:text-amber-700">
                    {!! $article->body !!}
                </div>

                {{-- Closing dua --}}
                <div class="mt-10 text-center">
                    <x-ornament type="divider" class="mb-4" />
                    <p class="font-arabic text-xl text-emerald-800">وَاللهُ أَعْلَمُ بِالصَّوَاب</p>
                    <p class="text-xs text-stone-500 italic mt-1">"Dan Allah lebih mengetahui kebenarannya."</p>
                </div>

                @if($article->tags->isNotEmpty())
                    <div class="mt-8 pt-6 border-t border-amber-200/60 flex flex-wrap gap-2">
                        @foreach($article->tags as $tag)
                            <a href="{{ route('tags.show', $tag) }}" class="px-3 py-1 text-xs bg-emerald-50 hover:bg-amber-50 text-emerald-800 hover:text-amber-700 border border-emerald-200/60 rounded-full font-medium">
                                #{{ $tag->name }}
                            </a>
                        @endforeach
                    </div>
                @endif
            </div>
        </article>

        <aside class="space-y-8">
            @if($related->isNotEmpty())
                <section class="bg-white border border-amber-200/60 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-emerald-800 text-white px-4 py-3 flex items-center gap-2">
                        <x-ornament type="star" class="w-4 h-4 text-amber-400" />
                        <h3 class="text-sm font-bold uppercase tracking-wider">Artikel Terkait</h3>
                    </div>
                    <div class="divide-y divide-amber-100">
                        @foreach($related as $rel)
                            @php($rbg = $palette[($rel->category_id ?? 0) % count($palette)])
                            <a href="{{ route('articles.show', $rel) }}" class="flex gap-3 p-4 hover:bg-amber-50/40 group">
                                <div class="w-20 aspect-square shrink-0 rounded bg-gradient-to-br {{ $rbg }} relative overflow-hidden">
                                    <div class="absolute inset-0 pattern-bg opacity-30"></div>
                                </div>
                                <div class="flex-1 min-w-0">
                                    <h4 class="text-sm font-bold leading-snug text-emerald-950 group-hover:text-amber-700 line-clamp-3">{{ $rel->title }}</h4>
                                    <time class="text-[11px] text-stone-500 capitalize block mt-1">{{ $rel->published_at?->translatedFormat('d F Y') }}</time>
                                </div>
                            </a>
                        @endforeach
                    </div>
                </section>
            @endif
        </aside>
    </div>
@endsection
