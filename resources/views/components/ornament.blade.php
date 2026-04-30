@props([
    'type' => 'star',
    'class' => 'w-5 h-5 text-amber-500',
])

@switch($type)
    @case('star')
        {{-- 8-point Khatim Sulayman star --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
            <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" opacity="0.55"/>
            <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" transform="rotate(22.5 16 16)"/>
        </svg>
        @break

    @case('divider')
        {{-- Arabesque horizontal divider with central star --}}
        <div {{ $attributes->merge(['class' => 'flex items-center justify-center gap-3 text-amber-600']) }}>
            <span class="flex-1 h-px bg-gradient-to-r from-transparent via-amber-500/60 to-amber-500"></span>
            <svg class="w-4 h-4" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" opacity="0.55"/>
                <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" transform="rotate(22.5 16 16)"/>
            </svg>
            <svg class="w-3 h-3" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <circle cx="16" cy="16" r="6"/>
            </svg>
            <svg class="w-4 h-4" viewBox="0 0 32 32" fill="currentColor" aria-hidden="true">
                <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" opacity="0.55"/>
                <polygon points="16,2 19.3,12.7 30,16 19.3,19.3 16,30 12.7,19.3 2,16 12.7,12.7" transform="rotate(22.5 16 16)"/>
            </svg>
            <span class="flex-1 h-px bg-gradient-to-l from-transparent via-amber-500/60 to-amber-500"></span>
        </div>
        @break

    @case('arch')
        {{-- Mihrab pointed arch silhouette (decorative top of cards) --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 200 30" preserveAspectRatio="none" aria-hidden="true">
            <path d="M0,30 L0,15 Q0,0 50,0 Q100,0 100,15 Q100,0 150,0 Q200,0 200,15 L200,30 Z" fill="currentColor"/>
        </svg>
        @break

    @case('pattern')
        {{-- Subtle repeating geometric tile (use as bg, set color via text-* class) --}}
        <div {{ $attributes->merge(['class' => 'absolute inset-0 opacity-10 text-amber-500 pointer-events-none']) }}
             style="background-image: url(&quot;data:image/svg+xml;utf8,<svg xmlns='http://www.w3.org/2000/svg' width='40' height='40' viewBox='0 0 40 40'><path d='M20 0 L24 16 L40 20 L24 24 L20 40 L16 24 L0 20 L16 16 Z' fill='%23d97706' opacity='0.5'/><circle cx='20' cy='20' r='2' fill='%23d97706'/></svg>&quot;);
                    background-size: 40px 40px;"></div>
        @break

    @case('corner')
        {{-- Decorative corner flourish (top-left of containers) --}}
        <svg {{ $attributes->merge(['class' => $class]) }} viewBox="0 0 40 40" fill="none" stroke="currentColor" stroke-width="1.2" aria-hidden="true">
            <path d="M2,2 Q20,2 20,20 Q20,2 38,2"/>
            <circle cx="20" cy="20" r="2.5" fill="currentColor"/>
        </svg>
        @break
@endswitch
