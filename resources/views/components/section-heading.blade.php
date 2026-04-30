@props(['accent' => 'amber'])

<h2 class="flex items-center gap-3 mb-5 text-xl font-extrabold uppercase tracking-wide text-slate-900">
    <span class="inline-block w-1.5 h-7 bg-amber-500 rounded"></span>
    {{ $slot }}
</h2>
