<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita & artikel.')">

    @hasSection('og_title')
        <meta property="og:title" content="@yield('og_title')">
        <meta property="og:description" content="@yield('og_description')">
        <meta property="og:type" content="article">
        <meta property="og:url" content="{{ url()->current() }}">
    @endif

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 100 100'><text y='.9em' font-size='90'>📰</text></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-50 text-stone-900 antialiased">
    <header class="bg-white border-b border-stone-200">
        <div class="max-w-6xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('home') }}" class="text-2xl font-bold text-emerald-700">{{ config('app.name') }}</a>
            <nav class="flex gap-4 text-sm">
                @foreach(\App\Models\Category::where('is_active', true)->orderBy('order')->take(6)->get() as $cat)
                    <a href="{{ route('categories.show', $cat) }}" class="text-stone-700 hover:text-emerald-700">{{ $cat->name }}</a>
                @endforeach
            </nav>
        </div>
    </header>

    <main class="max-w-6xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="border-t border-stone-200 bg-white mt-16">
        <div class="max-w-6xl mx-auto px-4 py-6 text-sm text-stone-500 flex justify-between">
            <span>&copy; {{ date('Y') }} {{ config('app.name') }}</span>
            <a href="/admin" class="hover:text-emerald-700">Admin</a>
        </div>
    </footer>
</body>
</html>
