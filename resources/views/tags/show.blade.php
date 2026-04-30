@extends('layouts.app')

@section('title', '#'.$tag->name)

@section('content')
    <header class="mb-8 bg-white border border-slate-200 rounded p-6 md:p-8">
        <div class="text-xs text-slate-500 mb-2">
            <a href="{{ route('home') }}" class="hover:text-amber-700">Beranda</a>
            <span class="mx-1">/</span>
            <span>Tag</span>
        </div>
        <h1 class="text-3xl md:text-4xl font-extrabold text-slate-900">#{{ $tag->name }}</h1>
    </header>

    @if($articles->isEmpty())
        <p class="text-slate-500">Belum ada artikel dengan tag ini.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div class="mt-8">{{ $articles->links() }}</div>
    @endif
@endsection
