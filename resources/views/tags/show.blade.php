@extends('layouts.app')

@section('title', '#'.$tag->name)

@section('content')
    <header class="mb-8 bg-white border border-amber-200/60 rounded-lg p-6 md:p-8 relative overflow-hidden shadow-sm">
        <div class="absolute inset-0 pattern-bg opacity-25 pointer-events-none"></div>
        <div class="relative">
            <div class="text-xs text-stone-500 mb-2">
                <a href="{{ route('home') }}" class="hover:text-amber-700">Beranda</a>
                <span class="mx-1">/</span>
                <span>Tag</span>
            </div>
            <div class="flex items-center gap-3 mb-2">
                <x-ornament type="star" class="w-7 h-7 text-amber-600" />
                <h1 class="text-3xl md:text-4xl font-extrabold text-emerald-950">#{{ $tag->name }}</h1>
            </div>
        </div>
    </header>

    @if($articles->isEmpty())
        <p class="text-stone-500">Belum ada artikel dengan tag ini.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div class="mt-8">{{ $articles->links() }}</div>
    @endif
@endsection
