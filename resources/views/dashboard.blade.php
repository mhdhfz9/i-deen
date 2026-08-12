<x-i-deen-program-layout :pageTitle="__('Program i-Deen')">
    {{-- Brand row (place logo PNGs in public/images/ if you have them: aadk-logo.png, jata-negara.png) --}}
    <div class="mx-auto flex w-full max-w-4xl flex-col items-center gap-6 sm:flex-row sm:justify-between sm:gap-8">
        <div class="flex shrink-0 items-center justify-center">
            @if (file_exists(public_path('images/aadk-logo.png')))
                <img src="{{ asset('images/aadk-logo.png') }}" alt="AADK" class="h-16 w-16 rounded-full object-cover ring-2 ring-white/20 sm:h-20 sm:w-20" />
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-white/10 text-xs font-semibold leading-tight text-white ring-2 ring-red-400/40 sm:h-20 sm:w-20 sm:text-sm">
                    AADK
                </div>
            @endif
        </div>

        <div class="flex-1 text-center">
            <h1 class="text-2xl font-bold tracking-wide text-white drop-shadow-[0_2px_12px_rgba(0,0,0,0.45)] sm:text-4xl">
                {{ __('Program i-Deen') }}
            </h1>
            <p class="mt-2 text-sm text-teal-100/95 sm:text-base">
                {{ __('Agensi Antidadah Kebangsaan Tahun 2025') }}
            </p>
            <p class="mt-1 text-xs font-semibold tracking-[0.25em] text-amber-200/95 sm:text-sm">
                {{ __('PERINGKAT AKHIR') }}
            </p>
        </div>

        <div class="flex shrink-0 items-center justify-center">
            @if (file_exists(public_path('images/jata-negara.png')))
                <img src="{{ asset('images/jata-negara.png') }}" alt="Jata Negara" class="h-16 w-16 object-contain sm:h-20 sm:w-20" />
            @else
                <div class="flex h-16 w-16 items-center justify-center rounded-full bg-amber-500/20 text-xs font-bold text-amber-100 ring-2 ring-amber-400/40 sm:h-20 sm:w-20">
                    MY
                </div>
            @endif
        </div>
    </div>

    {{-- Program tiles (match template layout) --}}
    <div class="mx-auto mt-10 w-full max-w-md px-1">
        <div class="grid grid-cols-2 gap-3 sm:gap-4">
            <a
                href="{{ route('events.index', ['program' => 'tilawah-negeri']) }}"
                class="flex min-h-[3.25rem] items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-rose-600 px-3 py-4 text-center text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/30 ring-1 ring-white/20 transition hover:brightness-110 hover:shadow-fuchsia-400/40 sm:min-h-[3.5rem] sm:text-base"
            >
                {{ __('Tilawah Negeri') }}
            </a>
            <a
                href="{{ route('events.index', ['program' => 'tilawah-puspen']) }}"
                class="flex min-h-[3.25rem] items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-rose-600 px-3 py-4 text-center text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/30 ring-1 ring-white/20 transition hover:brightness-110 hover:shadow-fuchsia-400/40 sm:min-h-[3.5rem] sm:text-base"
            >
                {{ __('Tilawah PUSPEN') }}
            </a>
            <a
                href="{{ route('events.index', ['program' => 'hafazan-negeri']) }}"
                class="flex min-h-[3.25rem] items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-rose-600 px-3 py-4 text-center text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/30 ring-1 ring-white/20 transition hover:brightness-110 hover:shadow-fuchsia-400/40 sm:min-h-[3.5rem] sm:text-base"
            >
                {{ __('Hafazan Negeri') }}
            </a>
            <a
                href="{{ route('events.index', ['program' => 'hafazan-puspen']) }}"
                class="flex min-h-[3.25rem] items-center justify-center rounded-2xl bg-gradient-to-br from-fuchsia-500 to-rose-600 px-3 py-4 text-center text-sm font-semibold text-white shadow-lg shadow-fuchsia-500/30 ring-1 ring-white/20 transition hover:brightness-110 hover:shadow-fuchsia-400/40 sm:min-h-[3.5rem] sm:text-base"
            >
                {{ __('Hafazan PUSPEN') }}
            </a>
            <a
                href="{{ route('events.index', ['program' => 'lagu-ketuhanan']) }}"
                class="col-span-2 flex min-h-[3.25rem] items-center justify-center rounded-2xl bg-gradient-to-br from-sky-400 to-cyan-600 px-4 py-4 text-center text-base font-bold text-white shadow-lg shadow-cyan-500/35 ring-1 ring-white/25 transition hover:brightness-110 sm:min-h-[3.5rem] sm:text-lg"
            >
                {{ __('Lagu Ketuhanan') }}
            </a>
        </div>
    </div>

    @if (isset($eventCount) && $eventCount > 0)
        <p class="mx-auto mt-8 max-w-md text-center text-sm text-teal-100/90">
            @if ($eventCount === 1)
                {{ __('You have one saved event.') }}
            @else
                {{ __('You have :count saved events.', ['count' => $eventCount]) }}
            @endif
            <a href="{{ route('events.index') }}" class="font-semibold text-cyan-200 underline decoration-cyan-400/60 underline-offset-2 hover:text-white">{{ __('View list') }}</a>
        </p>
    @endif

    {{-- Add event (glass card) --}}
    <div class="mx-auto mt-10 w-full max-w-lg rounded-2xl bg-white/10 p-6 shadow-2xl shadow-black/30 ring-1 ring-white/20 backdrop-blur-md">
        <h2 class="text-lg font-semibold text-white">{{ __('Add an event') }}</h2>
        <p class="mt-1 text-sm text-teal-100/80">{{ __('Event name and date') }}</p>

        <form method="POST" action="{{ route('events.store') }}" class="mt-6 space-y-4">
            @csrf
            <div>
                <label for="name" class="block text-sm font-medium text-teal-50">{{ __('Event name') }}</label>
                <input
                    id="name"
                    name="name"
                    type="text"
                    value="{{ old('name') }}"
                    required
                    autofocus
                    class="mt-1 block w-full rounded-lg border border-teal-400/30 bg-slate-950/40 px-3 py-2 text-white placeholder-white/35 shadow-inner focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-400/50"
                />
                @error('name')
                    <p class="mt-1 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <div>
                <label for="event_date" class="block text-sm font-medium text-teal-50">{{ __('Date') }}</label>
                <input
                    id="event_date"
                    name="event_date"
                    type="date"
                    value="{{ old('event_date') }}"
                    required
                    class="mt-1 block w-full rounded-lg border border-teal-400/30 bg-slate-950/40 px-3 py-2 text-white shadow-inner focus:border-cyan-300 focus:outline-none focus:ring-2 focus:ring-cyan-400/50 [color-scheme:dark]"
                />
                @error('event_date')
                    <p class="mt-1 text-sm text-rose-300">{{ $message }}</p>
                @enderror
            </div>
            <button
                type="submit"
                class="inline-flex w-full items-center justify-center rounded-xl bg-gradient-to-r from-teal-500 to-cyan-600 px-4 py-3 text-sm font-semibold text-white shadow-lg shadow-teal-500/30 transition hover:brightness-110 focus:outline-none focus:ring-2 focus:ring-cyan-300 focus:ring-offset-2 focus:ring-offset-slate-900 sm:w-auto sm:px-8"
            >
                {{ __('Add event') }}
            </button>
        </form>
    </div>
</x-i-deen-program-layout>
