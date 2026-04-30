@props(['arabic' => null])

<div class="mb-6">
    <div class="flex items-center gap-3">
        <x-ornament type="star" class="w-6 h-6 text-amber-600" />
        <h2 class="text-xl md:text-2xl font-extrabold uppercase tracking-wide text-emerald-900 flex items-baseline gap-3">
            {{ $slot }}
            @if($arabic)
                <span class="font-arabic text-lg text-amber-700 normal-case tracking-normal">{{ $arabic }}</span>
            @endif
        </h2>
        <span class="flex-1 h-px bg-gradient-to-r from-amber-500/60 to-transparent"></span>
        <x-ornament type="star" class="w-4 h-4 text-amber-500" />
    </div>
</div>
