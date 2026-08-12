<header class="bg-[#0c2340] text-white shadow-lg">
    <div class="mx-auto flex max-w-5xl flex-wrap items-center gap-4 px-4 py-5 sm:gap-6 sm:px-6">
        <div class="flex shrink-0 items-center">
            @if (file_exists(public_path('images/aadk-logo.png')))
                <img
                    src="{{ asset('images/aadk-logo.png') }}"
                    alt="{{ __('Agensi Antidadah Kebangsaan') }}"
                    class="h-16 w-16 rounded-full object-cover ring-2 ring-white/20 sm:h-20 sm:w-20"
                />
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white text-[#0c2340] shadow-inner ring-2 ring-white/30 sm:h-20 sm:w-20" aria-hidden="true">
                    <svg class="h-10 w-10 sm:h-12 sm:w-12" viewBox="0 0 48 48" fill="currentColor">
                        <circle cx="24" cy="24" r="22" fill="none" stroke="currentColor" stroke-width="2" opacity="0.35"/>
                        <path fill="currentColor" d="M24 8c-4 8-8 14-8 20a8 8 0 1016 0c0-6-4-12-8-20z"/>
                    </svg>
                </div>
            @endif
        </div>
        <div class="min-w-0 flex-1">
            <p class="text-[11px] font-semibold uppercase tracking-[0.2em] text-sky-200/90 sm:text-xs">
                {{ __('Kerajaan Malaysia') }}
            </p>
            <h1 class="mt-0.5 text-lg font-bold leading-snug tracking-tight sm:text-2xl">
                {{ __('Agensi Antidadah Kebangsaan') }}
            </h1>
            <p class="mt-1 text-sm font-medium text-sky-100/95">
                <span class="font-semibold text-white">AADK</span>
                <span class="mx-2 text-sky-300/80" aria-hidden="true">|</span>
                {{ $programLine ?? __('Program i-Deen') }}
            </p>
        </div>
    </div>
    <div class="h-1 bg-gradient-to-r from-[#8b6914] via-[#d4af37] to-[#8b6914]" aria-hidden="true"></div>
</header>
