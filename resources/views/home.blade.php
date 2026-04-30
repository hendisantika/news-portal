@extends('layouts.app')

@section('title', 'Beranda')

@php
    $palette = ['from-slate-700 to-slate-900', 'from-blue-700 to-slate-900', 'from-emerald-700 to-slate-900', 'from-amber-700 to-slate-900', 'from-rose-700 to-slate-900', 'from-indigo-700 to-slate-900'];
@endphp

@section('content')
    {{-- HERO: lead article (left, 2/3) + 4 small cards (right, 1/3) --}}
    @if($featured->isNotEmpty())
        @php($lead = $featured->first())
        @php($leadBg = $palette[($lead->category_id ?? 0) % count($palette)])
        <section class="grid lg:grid-cols-3 gap-6 mb-12">
            <article class="lg:col-span-2 bg-white border border-slate-200 rounded overflow-hidden group">
                <a href="{{ route('articles.show', $lead) }}" class="block">
                    <div class="aspect-[16/9] bg-gradient-to-br {{ $leadBg }} relative">
                        <div class="absolute inset-0 flex flex-col justify-end p-6 bg-gradient-to-t from-black/70 to-transparent text-white">
                            @if($lead->category)
                                <span class="bg-amber-500 text-slate-900 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded inline-block w-fit mb-3">{{ $lead->category->name }}</span>
                            @endif
                            <h2 class="text-2xl md:text-4xl font-extrabold leading-tight group-hover:text-amber-300 transition">{{ $lead->title }}</h2>
                            <div class="mt-3 text-sm text-slate-200 flex gap-2 capitalize">
                                <span>{{ $lead->author?->name }}</span>
                                <span>&bull;</span>
                                <time>{{ $lead->published_at?->translatedFormat('l, d F Y') }}</time>
                            </div>
                        </div>
                    </div>
                </a>
                @if($lead->excerpt)
                    <div class="p-6 text-slate-700 leading-relaxed">{{ $lead->excerpt }}</div>
                @endif
            </article>

            <div class="grid gap-4 content-start">
                @foreach($featured->skip(1)->take(4) as $article)
                    <a href="{{ route('articles.show', $article) }}" class="group flex gap-3 bg-white border border-slate-200 rounded p-3 hover:shadow-md transition">
                        @php($bg = $palette[($article->category_id ?? 0) % count($palette)])
                        <div class="w-24 aspect-square shrink-0 rounded bg-gradient-to-br {{ $bg }}"></div>
                        <div class="flex-1 min-w-0">
                            @if($article->category)
                                <span class="text-[10px] uppercase tracking-wider text-amber-700 font-bold">{{ $article->category->name }}</span>
                            @endif
                            <h4 class="text-sm font-bold leading-snug text-slate-900 group-hover:text-amber-700 line-clamp-3">{{ $article->title }}</h4>
                            <time class="text-[11px] text-slate-500 capitalize block mt-1">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    {{-- 2-column body: TERKINI (main) + sidebar (TERPOPULER, POJOK KETUA, TANYA JAWAB) --}}
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-section-heading>Terkini</x-section-heading>
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($latest as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
            <div class="mt-8">{{ $latest->links() }}</div>
        </div>

        <aside class="space-y-8">
            @if($leadership)
                <section class="bg-white border border-slate-200 rounded overflow-hidden">
                    <div class="bg-slate-900 text-white px-4 py-3">
                        <h3 class="text-sm font-bold uppercase tracking-wider">Pojok Ketua</h3>
                    </div>
                    @php($lbg = $palette[($leadership->category_id ?? 0) % count($palette)])
                    <a href="{{ route('articles.show', $leadership) }}" class="block group">
                        <div class="aspect-[16/9] bg-gradient-to-br {{ $lbg }}"></div>
                        <div class="p-4">
                            <h4 class="text-base font-bold leading-snug text-slate-900 group-hover:text-amber-700">{{ $leadership->title }}</h4>
                            <div class="mt-2 text-xs text-slate-500 capitalize">
                                {{ $leadership->author?->name }} &bull; {{ $leadership->published_at?->translatedFormat('d F Y') }}
                            </div>
                        </div>
                    </a>
                </section>
            @endif

            @if($popular->isNotEmpty())
                <section class="bg-white border border-slate-200 rounded overflow-hidden">
                    <div class="bg-amber-500 text-slate-900 px-4 py-3">
                        <h3 class="text-sm font-bold uppercase tracking-wider">Terpopuler</h3>
                    </div>
                    <ol class="divide-y divide-slate-200">
                        @foreach($popular as $i => $article)
                            <li class="p-4 flex gap-3">
                                <span class="text-3xl font-extrabold text-slate-200 leading-none w-8">{{ $i + 1 }}</span>
                                <div class="flex-1">
                                    <a href="{{ route('articles.show', $article) }}" class="text-sm font-semibold leading-snug text-slate-900 hover:text-amber-700 line-clamp-3">{{ $article->title }}</a>
                                    <div class="mt-1 text-[11px] text-slate-500 flex gap-2">
                                        <span>{{ number_format($article->views_count) }} dibaca</span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            <section class="bg-slate-900 text-white p-6 rounded">
                <h3 class="text-sm font-bold uppercase tracking-wider text-amber-400">Tanya Jawab</h3>
                <p class="mt-2 text-lg font-bold leading-tight">Anda Punya Pertanyaan?</p>
                <p class="mt-2 text-sm text-slate-300">Sampaikan pertanyaan Anda dan dapatkan jawaban dari para pakar.</p>
                <a href="#" class="mt-4 inline-block bg-amber-500 hover:bg-amber-400 text-slate-900 text-sm font-bold px-4 py-2 rounded">Ajukan Pertanyaan</a>
            </section>

            <section class="bg-white border border-slate-200 rounded p-6">
                <h3 class="text-sm font-bold uppercase tracking-wider text-slate-900 mb-3">Kategori</h3>
                <ul class="space-y-2 text-sm">
                    @foreach($categories as $cat)
                        <li class="flex items-center justify-between">
                            <a href="{{ route('categories.show', $cat) }}" class="text-slate-700 hover:text-amber-700">{{ $cat->name }}</a>
                            <span class="text-xs text-slate-400">{{ $cat->articles_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
@endsection
