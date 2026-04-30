<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', config('app.name')) — {{ config('app.name') }}</title>
    <meta name="description" content="@yield('meta_description', 'Portal berita & artikel Islam.')">

    @hasSection('og_title')
        <meta property="og:title" content="@yield('og_title')">
        <meta property="og:description" content="@yield('og_description')">
        <meta property="og:type" content="article">
        <meta property="og:url" content="{{ url()->current() }}">
    @endif

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Amiri:wght@400;700&family=Scheherazade+New:wght@400;700&display=swap" rel="stylesheet">

    <link rel="icon" type="image/svg+xml" href="data:image/svg+xml,<svg xmlns='http://www.w3.org/2000/svg' viewBox='0 0 32 32'><polygon points='16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7' fill='%23047857'/><polygon points='16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7' transform='rotate(22.5 16 16)' fill='%2310b981'/></svg>">
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    <style>
        .font-arabic { font-family: 'Amiri', 'Scheherazade New', serif; }
        .pattern-bg {
            background-image: url("data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='60' height='60' viewBox='0 0 60 60'><g fill='none' stroke='%23d97706' stroke-width='0.6' opacity='0.35'><polygon points='30,4 35,22 53,22 38,32 44,50 30,40 16,50 22,32 7,22 25,22'/><circle cx='30' cy='30' r='4'/><circle cx='30' cy='30' r='10' opacity='0.4'/></g></svg>");
            background-size: 60px 60px;
        }
    </style>
</head>
<body class="min-h-screen bg-amber-50/40 text-stone-800 antialiased font-sans">

    {{-- TOP BAR with Arabic greeting + date --}}
    <div class="bg-emerald-950 text-amber-100 text-xs">
        <div class="max-w-7xl mx-auto px-4 py-2 flex items-center justify-between gap-4">
            <span class="font-arabic text-sm text-amber-200 hidden sm:inline">السَّلَامُ عَلَيْكُمْ وَرَحْمَةُ اللهِ</span>
            <span class="capitalize text-amber-100/90">{{ \Carbon\Carbon::now()->translatedFormat('l, d F Y') }}</span>
            <div class="hidden md:flex items-center gap-4 text-amber-100/80">
                <a href="#" class="hover:text-white">Facebook</a>
                <a href="#" class="hover:text-white">Instagram</a>
                <a href="#" class="hover:text-white">YouTube</a>
                <a href="/admin" class="hover:text-white">Admin</a>
            </div>
        </div>
    </div>

    {{-- BISMILLAH band --}}
    <div class="bg-gradient-to-b from-emerald-50 to-amber-50/40 border-b border-amber-200/60">
        <div class="max-w-7xl mx-auto px-4 py-2 text-center">
            <span class="font-arabic text-2xl md:text-3xl text-emerald-800 tracking-wide">
                بِسْمِ اللهِ الرَّحْمَنِ الرَّحِيْمِ
            </span>
        </div>
    </div>

    {{-- BRAND HEADER --}}
    <header class="bg-white border-b border-amber-200/60 shadow-sm relative overflow-hidden">
        <div class="absolute inset-0 pattern-bg opacity-40 pointer-events-none"></div>
        <div class="relative max-w-7xl mx-auto px-4 py-5 flex items-center justify-between gap-6">
            <a href="{{ route('home') }}" class="flex items-center gap-3">
                <div class="w-12 h-12 flex items-center justify-center text-emerald-800">
                    <x-ornament type="star" class="w-12 h-12" />
                </div>
                <div>
                    <div class="text-xl font-extrabold tracking-tight text-emerald-900 leading-none">{{ config('app.name') }}</div>
                    <div class="text-[11px] uppercase tracking-[0.2em] text-amber-700 font-semibold mt-1">Portal Berita Islam</div>
                </div>
            </a>

            <form action="#" method="get" class="hidden md:flex items-center bg-emerald-50 border border-emerald-200/60 rounded-full px-4 py-2 w-72">
                <svg class="w-4 h-4 text-emerald-700" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="11" cy="11" r="7"/><path d="m21 21-4.3-4.3"/></svg>
                <input type="search" name="q" placeholder="Cari berita & kajian..." class="bg-transparent border-0 outline-none text-sm flex-1 ml-2 placeholder:text-emerald-700/60">
            </form>
        </div>

        <nav class="bg-emerald-800 text-white relative">
            <div class="max-w-7xl mx-auto px-4 flex items-center gap-1 overflow-x-auto">
                <a href="{{ route('home') }}" class="px-4 py-3 text-sm font-semibold uppercase tracking-wide hover:bg-emerald-900 whitespace-nowrap flex items-center gap-2">
                    <x-ornament type="star" class="w-3 h-3 text-amber-400" />
                    Beranda
                </a>
                @foreach(\App\Models\Category::where('is_active', true)->orderBy('order')->take(8)->get() as $cat)
                    <a href="{{ route('categories.show', $cat) }}"
                       class="px-4 py-3 text-sm font-semibold uppercase tracking-wide hover:bg-emerald-900 whitespace-nowrap {{ request()->routeIs('categories.show') && request()->route('category')?->id === $cat->id ? 'bg-emerald-900 text-amber-300' : '' }}">
                        {{ $cat->name }}
                    </a>
                @endforeach
            </div>
        </nav>
    </header>

    <main class="max-w-7xl mx-auto px-4 py-8">
        @yield('content')
    </main>

    {{-- FOOTER with dua + ornament --}}
    <footer class="bg-emerald-950 text-emerald-100 mt-16 relative overflow-hidden">
        <div class="absolute inset-0 pattern-bg opacity-20 pointer-events-none"></div>

        <div class="relative max-w-7xl mx-auto px-4 pt-12 pb-6">
            <div class="text-center mb-10">
                <x-ornament type="divider" class="text-amber-400 mb-4" />
                <p class="font-arabic text-xl md:text-2xl text-amber-200 leading-relaxed">
                    رَبَّنَا تَقَبَّلْ مِنَّا ۖ إِنَّكَ أَنْتَ السَّمِيعُ الْعَلِيمُ
                </p>
                <p class="text-xs text-emerald-300 italic mt-2">
                    "Ya Tuhan kami, terimalah dari kami (amalan kami), sesungguhnya Engkaulah Yang Maha Mendengar lagi Maha Mengetahui." (QS. Al-Baqarah: 127)
                </p>
                <x-ornament type="divider" class="text-amber-400 mt-4" />
            </div>

            <div class="grid md:grid-cols-4 gap-10">
                <div class="md:col-span-2">
                    <div class="flex items-center gap-3 mb-3">
                        <x-ornament type="star" class="w-9 h-9 text-amber-400" />
                        <div class="text-lg font-extrabold text-white">{{ config('app.name') }}</div>
                    </div>
                    <p class="text-sm leading-relaxed text-emerald-200/90 max-w-md">
                        Portal berita, kajian, dan tausiyah yang menyajikan informasi Islami secara terpercaya untuk umat.
                    </p>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-300 mb-4 flex items-center gap-2">
                        <x-ornament type="star" class="w-3 h-3 text-amber-400" /> Informasi
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-amber-300">Tentang Kami</a></li>
                        <li><a href="#" class="hover:text-amber-300">Redaksi</a></li>
                        <li><a href="#" class="hover:text-amber-300">Pedoman Media Siber</a></li>
                        <li><a href="#" class="hover:text-amber-300">Kontak</a></li>
                    </ul>
                </div>

                <div>
                    <h3 class="text-sm font-bold uppercase tracking-wider text-amber-300 mb-4 flex items-center gap-2">
                        <x-ornament type="star" class="w-3 h-3 text-amber-400" /> Ikuti Kami
                    </h3>
                    <ul class="space-y-2 text-sm">
                        <li><a href="#" class="hover:text-amber-300">Facebook</a></li>
                        <li><a href="#" class="hover:text-amber-300">Instagram</a></li>
                        <li><a href="#" class="hover:text-amber-300">Twitter / X</a></li>
                        <li><a href="#" class="hover:text-amber-300">YouTube</a></li>
                    </ul>
                </div>
            </div>
        </div>

        <div class="relative border-t border-emerald-900/60">
            <div class="max-w-7xl mx-auto px-4 py-4 text-xs text-emerald-300/80 flex flex-col md:flex-row justify-between gap-2">
                <span>&copy; {{ date('Y') }} {{ config('app.name') }}. Hak cipta dilindungi.</span>
                <span class="font-arabic text-amber-300">وَاللهُ أَعْلَمُ بِالصَّوَاب</span>
            </div>
        </div>
    </footer>
</body>
</html>
