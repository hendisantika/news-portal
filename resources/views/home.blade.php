@extends('layouts.app')

@section('title', 'Beranda')

@section('content')
    @if($featured->isNotEmpty())
        <section class="mb-10">
            <h2 class="text-xs uppercase tracking-wide text-emerald-700 font-semibold mb-3">Sorotan</h2>
            <div class="grid md:grid-cols-2 gap-6">
                @php($lead = $featured->first())
                <article class="md:row-span-2 bg-white border border-stone-200 rounded-lg p-6">
                    <span class="text-xs uppercase tracking-wide text-emerald-700 font-semibold">{{ $lead->category?->name }}</span>
                    <h3 class="mt-2 text-2xl font-bold leading-tight">
                        <a href="{{ route('articles.show', $lead) }}" class="hover:text-emerald-700">{{ $lead->title }}</a>
                    </h3>
                    @if($lead->excerpt)
                        <p class="mt-3 text-stone-600">{{ $lead->excerpt }}</p>
                    @endif
                    <div class="mt-4 text-sm text-stone-500">{{ $lead->author?->name }} &middot; {{ $lead->published_at?->format('d M Y') }}</div>
                </article>

                <div class="grid gap-4">
                    @foreach($featured->skip(1)->take(4) as $article)
                        <x-article-card :article="$article" />
                    @endforeach
                </div>
            </div>
        </section>
    @endif

    <section>
        <h2 class="text-xs uppercase tracking-wide text-emerald-700 font-semibold mb-3">Terbaru</h2>
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($latest as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div class="mt-8">{{ $latest->links() }}</div>
    </section>
@endsection
