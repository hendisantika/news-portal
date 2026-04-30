@extends('layouts.app')

@section('title', 'Beranda')

@php
    $palette = ['from-emerald-700 to-emerald-950', 'from-teal-700 to-emerald-950', 'from-amber-700 to-emerald-950', 'from-rose-700 to-emerald-950', 'from-indigo-700 to-emerald-950', 'from-cyan-700 to-emerald-950'];
@endphp

@section('content')
    {{-- HERO with mihrab arch + lead + 4 cards --}}
    @if($featured->isNotEmpty())
        @php($lead = $featured->first())
        @php($leadBg = $palette[($lead->category_id ?? 0) % count($palette)])
        <section class="grid lg:grid-cols-3 gap-6 mb-12">
            <article class="lg:col-span-2 bg-white border border-amber-200/60 rounded-lg overflow-hidden group relative shadow-sm">
                <a href="{{ route('articles.show', $lead) }}" class="block">
                    <div class="aspect-[16/9] bg-gradient-to-br {{ $leadBg }} relative">
                        {{-- subtle geometric pattern overlay on hero --}}
                        <div class="absolute inset-0 pattern-bg opacity-25"></div>

                        {{-- mihrab arch silhouette at the top --}}
                        <svg class="absolute top-0 left-1/2 -translate-x-1/2 text-white/15 w-1/2 h-32" viewBox="0 0 200 100" preserveAspectRatio="none" aria-hidden="true">
                            <path d="M20,100 L20,55 Q20,10 100,10 Q180,10 180,55 L180,100 Z" fill="currentColor"/>
                        </svg>

                        <div class="absolute inset-0 flex flex-col justify-end p-6 bg-gradient-to-t from-emerald-950/85 via-emerald-950/40 to-transparent text-white">
                            @if($lead->category)
                                <span class="bg-amber-400 text-emerald-950 text-[10px] uppercase tracking-wider font-bold px-2 py-1 rounded inline-block w-fit mb-3 flex items-center gap-1">
                                    <x-ornament type="star" class="w-3 h-3" />
                                    {{ $lead->category->name }}
                                </span>
                            @endif
                            <h2 class="text-2xl md:text-4xl font-extrabold leading-tight group-hover:text-amber-300 transition">{{ $lead->title }}</h2>
                            <div class="mt-3 text-sm text-amber-100/90 flex gap-2 capitalize">
                                <span>{{ $lead->author?->name }}</span>
                                <span>&bull;</span>
                                <time>{{ $lead->published_at?->translatedFormat('l, d F Y') }}</time>
                            </div>
                        </div>
                    </div>
                </a>
                @if($lead->excerpt)
                    <div class="p-6 text-stone-700 leading-relaxed border-t-2 border-dotted border-amber-300/60">{{ $lead->excerpt }}</div>
                @endif
            </article>

            <div class="grid gap-4 content-start">
                @foreach($featured->skip(1)->take(4) as $article)
                    <a href="{{ route('articles.show', $article) }}" class="group flex gap-3 bg-white border border-amber-200/60 rounded-lg p-3 hover:shadow-md hover:border-amber-400 transition">
                        @php($bg = $palette[($article->category_id ?? 0) % count($palette)])
                        <div class="w-24 aspect-square shrink-0 rounded bg-gradient-to-br {{ $bg }} relative overflow-hidden">
                            <div class="absolute inset-0 pattern-bg opacity-30"></div>
                        </div>
                        <div class="flex-1 min-w-0">
                            @if($article->category)
                                <span class="text-[10px] uppercase tracking-wider text-amber-700 font-bold flex items-center gap-1">
                                    <x-ornament type="star" class="w-2.5 h-2.5" /> {{ $article->category->name }}
                                </span>
                            @endif
                            <h4 class="text-sm font-bold leading-snug text-emerald-950 group-hover:text-amber-700 line-clamp-3">{{ $article->title }}</h4>
                            <time class="text-[11px] text-stone-500 capitalize block mt-1">{{ $article->published_at?->translatedFormat('d F Y') }}</time>
                        </div>
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <x-ornament type="divider" class="mb-10" />

    {{-- 2-column body --}}
    <div class="grid lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2">
            <x-section-heading arabic="الْأَخْبَارُ">Terkini</x-section-heading>
            <div class="grid sm:grid-cols-2 gap-6">
                @foreach($latest as $article)
                    <x-article-card :article="$article" />
                @endforeach
            </div>
            <div class="mt-8">{{ $latest->links() }}</div>
        </div>

        <aside class="space-y-8">
            @if($leadership)
                <section class="bg-white border border-amber-200/60 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-emerald-800 text-white px-4 py-3 flex items-center gap-2">
                        <x-ornament type="star" class="w-4 h-4 text-amber-400" />
                        <h3 class="text-sm font-bold uppercase tracking-wider">Pojok Ketua</h3>
                    </div>
                    @php($lbg = $palette[($leadership->category_id ?? 0) % count($palette)])
                    <a href="{{ route('articles.show', $leadership) }}" class="block group">
                        <div class="aspect-[16/9] bg-gradient-to-br {{ $lbg }} relative overflow-hidden">
                            <div class="absolute inset-0 pattern-bg opacity-25"></div>
                        </div>
                        <div class="p-4">
                            <h4 class="text-base font-bold leading-snug text-emerald-950 group-hover:text-amber-700">{{ $leadership->title }}</h4>
                            <div class="mt-2 text-xs text-stone-500 capitalize">
                                {{ $leadership->author?->name }} &bull; {{ $leadership->published_at?->translatedFormat('d F Y') }}
                            </div>
                        </div>
                    </a>
                </section>
            @endif

            @if($popular->isNotEmpty())
                <section class="bg-white border border-amber-200/60 rounded-lg overflow-hidden shadow-sm">
                    <div class="bg-amber-400 text-emerald-950 px-4 py-3 flex items-center gap-2">
                        <x-ornament type="star" class="w-4 h-4" />
                        <h3 class="text-sm font-bold uppercase tracking-wider">Terpopuler</h3>
                    </div>
                    <ol class="divide-y divide-amber-100">
                        @foreach($popular as $i => $article)
                            <li class="p-4 flex gap-3">
                                <span class="text-3xl font-extrabold text-amber-300 leading-none w-8">{{ $i + 1 }}</span>
                                <div class="flex-1">
                                    <a href="{{ route('articles.show', $article) }}" class="text-sm font-semibold leading-snug text-emerald-950 hover:text-amber-700 line-clamp-3">{{ $article->title }}</a>
                                    <div class="mt-1 text-[11px] text-stone-500 flex gap-2">
                                        <span>{{ number_format($article->views_count) }} dibaca</span>
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ol>
                </section>
            @endif

            <section class="relative bg-emerald-900 text-white p-6 rounded-lg overflow-hidden">
                <div class="absolute inset-0 pattern-bg opacity-20"></div>
                <div class="relative">
                    <div class="flex items-center gap-2 text-amber-300">
                        <x-ornament type="star" class="w-4 h-4" />
                        <h3 class="text-sm font-bold uppercase tracking-wider">Tanya Jawab Istifta</h3>
                    </div>
                    <p class="font-arabic text-2xl text-amber-200 mt-3 leading-relaxed">سَلْنَا نُجِبْكَ</p>
                    <p class="mt-2 text-lg font-bold leading-tight">Anda Punya Pertanyaan?</p>
                    <p class="mt-2 text-sm text-emerald-100/90">Sampaikan pertanyaan Anda dan dapatkan jawaban dari para ulama dan asatidz.</p>
                    <a href="#" class="mt-4 inline-block bg-amber-400 hover:bg-amber-300 text-emerald-950 text-sm font-bold px-4 py-2 rounded">Ajukan Pertanyaan</a>
                </div>
            </section>

            <section class="bg-white border border-amber-200/60 rounded-lg p-6 shadow-sm">
                <h3 class="text-sm font-bold uppercase tracking-wider text-emerald-900 mb-3 flex items-center gap-2">
                    <x-ornament type="star" class="w-3 h-3 text-amber-500" /> Kategori
                </h3>
                <ul class="space-y-2 text-sm">
                    @foreach($categories as $cat)
                        <li class="flex items-center justify-between">
                            <a href="{{ route('categories.show', $cat) }}" class="text-stone-700 hover:text-amber-700 flex items-center gap-2">
                                <span class="w-1.5 h-1.5 rounded-full bg-amber-500"></span>
                                {{ $cat->name }}
                            </a>
                            <span class="text-xs text-stone-400">{{ $cat->articles_count }}</span>
                        </li>
                    @endforeach
                </ul>
            </section>
        </aside>
    </div>
@endsection
