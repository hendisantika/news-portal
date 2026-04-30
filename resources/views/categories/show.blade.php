@extends('layouts.app')

@section('title', $category->name)
@section('meta_description', $category->description)

@section('content')
    <header class="mb-8">
        <h1 class="text-3xl font-bold">{{ $category->name }}</h1>
        @if($category->description)
            <p class="mt-2 text-stone-600">{{ $category->description }}</p>
        @endif
    </header>

    @if($articles->isEmpty())
        <p class="text-stone-500">Belum ada artikel di kategori ini.</p>
    @else
        <div class="grid sm:grid-cols-2 lg:grid-cols-3 gap-6">
            @foreach($articles as $article)
                <x-article-card :article="$article" />
            @endforeach
        </div>
        <div class="mt-8">{{ $articles->links() }}</div>
    @endif
@endsection
