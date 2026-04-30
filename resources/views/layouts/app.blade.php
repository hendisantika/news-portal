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
<body class="min-h-screen bg-stone-100 text-slate-900 antialiased font-sans">

    <div class="bg-slate-900 text-slate-200 text-xs">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between">
            <span class="capitalize">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            <div class="hidden sm:flex items-center gap-4 text-slate-300">
                <a href="#" class="hover:text-white">Facebook</a>
                <a href="#" class="hover:text-white">Instagram</a>
                <a href="#" class="hover:text-white">YouTube</a>
                <a href="/admin" class="hover:text-white">Admin</a>
            </div>
        </div>
    </div>

    <header class="bg-white border-b border-slate-200 shadow-sm">
        <div class="max-w-7xl mx-auto px-4 py-5 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 rounded-full bg-slate-900 text-white flex items-center justify-center font-bold text-xl">N</div>
                <div>
                    <div class="text-xl font-extrabold tracking-tight text-slate-900 leading-none">{{ config('app.name') }}</div>
                    <div class="text-[11px] uppercase tracking-[0.2em] text-amber-600 font-semibold mt-1">News Portal</div>
                </div>
            </a>

            <form action="#" method="get" class="hidden md:flex items-center bg-slate-100 rounded-full px-4 py-2 w-72">
                <svg class="w-4 h-4 text-slate-500" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" placeholder="Cari berita..." class="bg-transparent border-0 outline-none text-sm flex-1 ml-2">
            </form>
        </div>

        <nav class="bg-slate-900 text-white">
            <div class="max-w-7xl mx-auto px-4 flex items-center gap-1 overflow-x-auto">
                <a href="{{ route('home') }}" class="px-4 py-3 text-sm font-semibold uppercase tracking-wide hover:bg-slate-800 whitespace-nowrap">Beranda</a>
                @foreach(\App\Models\Category::where('is_active', true)->orderBy('order')->take(8)->get() as $cat)
                    <a href="{{ route('categories.show', $cat) }}"
                       class="px-4 py-3 text-sm font-semibold uppercase tracking-wide hover:bg-slate-800 whitespace-nowrap {{ request()->routeIs('categories.show') && request()->route('category')?->id === $cat->id ? 'bg-slate-800 text-amber-400' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    <footer class="bg-slate-900 text-slate-300 mt-16">
        <div class="max-w-7xl mx-auto px-4 py-12 grid md:grid-cols-4 gap-10">
            <div class="md:col-span-2">
                <div class="flex items-center gap-3 mb-3">
                    <div class="w-10 h-10 rounded-full bg-white text-slate-900 flex items-center justify-center font-bold">N</div>
                    <div class="text-lg font-extrabold text-white">{{ config('app.name') }}</div>
                </div>
                <p class="text-sm leading-relaxed text-slate-400 max-w-md">
                    Portal berita dan artikel yang menyajikan informasi terkini, kajian, dan opini secara terpercaya.
                </p>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Informasi</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Tentang Kami</a></li>
                    <li><a href="#" class="hover:text-white">Redaksi</a></li>
                    <li><a href="#" class="hover:text-white">Pedoman Media Siber</a></li>
                    <li><a href="#" class="hover:text-white">Kontak</a></li>
                </ul>
            </div>

            <div>
                <h3 class="text-sm font-bold uppercase tracking-wider text-white mb-4">Ikuti Kami</h3>
                <ul class="space-y-2 text-sm">
                    <li><a href="#" class="hover:text-white">Facebook</a></li>
                    <li><a href="#" class="hover:text-white">Instagram</a></li>
                    <li><a href="#" class="hover:text-white">Twitter / X</a></li>
                    <li><a href="#" class="hover:text-white">YouTube</a></li>
                </ul>
            </div>
        </div>
        <div class="border-t border-slate-800">
            <div class="max-w-7xl mx-auto px-4 py-4 text-xs text-slate-500 flex flex-col md:flex-row justify-between gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi.</span>
                <span>Dibangun dengan Laravel & Filament.</span>
            </div>
        </div>
    </footer>
</body>
</html>
