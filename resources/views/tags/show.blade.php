@extends('layouts.app')

@section('title', '#'.$tag->name)

@section('content')
    <header class="mb-8">
        <h1 class="text-3xl font-bold">#{{ $tag->name }}</h1>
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
