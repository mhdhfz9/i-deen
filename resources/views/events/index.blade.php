<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>i-Deen</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen"
      x-data="{ open: false, confirmOpen: false, confirmName: '', confirmAction: '' }"
      x-on:open-delete-confirm.window="confirmName = $event.detail.name; confirmAction = $event.detail.action; confirmOpen = true">
      
      <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex h-16 items-center gap-4">
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <div class="app-nav-actions gap-3">
                    @if (auth()->user()?->isAdmin())
                    <a href="{{ route('admin.dashboard') }}" class="app-nav-link">Pentadbir</a>
                    <span class="app-nav-sep">|</span>
                    @endif
                    <a href="{{ route('profile.edit') }}" class="app-nav-link app-nav-link--accent">Profil</a>
                    <span class="app-nav-sep">|</span>
                    <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                        @csrf
                        <button type="submit" class="app-nav-link">Log keluar</button>
                    </form>
                </div>
            </div>
        </div>
    </nav>
    
    <main class="app-main app-shell">
        <div class="mb-10 flex flex-col items-start justify-between gap-4 sm:flex-row sm:items-center">
            <div>
                <h2 class="text-3xl font-extrabold tracking-tight text-gray-900">Senarai Program</h2>
            </div>

            @if (auth()->user()?->isAdmin())
                <button type="button" @click="open = true"
                    class="inline-flex w-full items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow-md transition hover:bg-indigo-700 hover:shadow-lg active:scale-95 sm:w-auto">
                    <svg class="mr-2 h-5 w-5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                    </svg>
                    Tambah Program
                </button>
            @endif
        </div>

        @if(session('status'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="space-y-4">
            @forelse($events as $event)
                @php
                    $isPast = $event->event_date->lt(today());
                @endphp
                <div @class([
                    'glass p-6 rounded-2xl flex flex-col gap-4 sm:flex-row sm:justify-between sm:items-center group transition hover:-translate-y-0.5 hover:shadow-xl',
                    'ring-1 ring-emerald-200/60' => $isPast,
                ])>
                    <div class="flex items-center gap-4 min-w-0 flex-1">
                        <div @class([
                            'p-3 rounded-lg shrink-0',
                            'bg-green-100 text-green-700' => $isPast,
                            'bg-indigo-50 text-indigo-600' => ! $isPast,
                        ])>
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h4 class="font-bold text-lg text-gray-900 truncate">{{ $event->name }}</h4>
                            <p class="text-sm text-gray-600">{{ $event->event_date->format('F d, Y') }}</p>
                        </div>
                    </div>
                    <div class="flex flex-wrap items-center gap-2 sm:gap-3 shrink-0 sm:pl-2">
                        <a href="{{ route('judge.select.show', $event) }}"
                            class="inline-flex items-center justify-center px-4 py-2 text-sm font-semibold rounded-lg border border-indigo-200 bg-white text-indigo-700 hover:bg-indigo-50 transition active:scale-[0.98]">
                            <svg class="w-4 h-4 mr-1.5 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            </svg>
                            Lihat
                        </a>
                        @if (auth()->user()?->isAdmin())
                            <a href="{{ route('events.setup.hub', $event) }}"
                                class="inline-flex items-center justify-center rounded-lg border border-slate-200 bg-white px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-50 active:scale-[0.98]">
                                <svg class="mr-1.5 h-4 w-4 shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                                </svg>
                                Tetapan
                            </a>
                            <form method="POST" action="{{ route('events.destroy', $event) }}" class="inline-flex"
                                  x-ref="deleteForm_{{ $event->id }}">
                                @csrf
                                @method('DELETE')
                                <button type="button"
                                    @click="$dispatch('open-delete-confirm', { name: @js($event->name), action: $refs.deleteForm_{{ $event->id }} })"
                                    class="inline-flex items-center justify-center rounded-lg border border-red-200 bg-white px-3 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-50 active:scale-[0.98]"
                                    aria-label="Padam program {{ $event->name }}">
                                    <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M1 7h22M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"></path>
                                    </svg>
                                    <span class="sr-only sm:not-sr-only sm:ml-1.5">Padam</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            @empty
                <div class="rounded-2xl border-2 border-dashed border-indigo-200/80 bg-white/90 px-6 py-16 text-center shadow-sm ring-1 ring-slate-200/60">
                    <div class="mx-auto mb-5 flex h-16 w-16 items-center justify-center rounded-full bg-indigo-50 text-indigo-500">
                        <svg class="h-9 w-9" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                        </svg>
                    </div>
                    <p class="text-lg font-semibold text-gray-900">Tiada program dalam senarai</p>
                    <p class="mx-auto mt-2 max-w-md text-sm text-gray-600">
                        @if (auth()->user()?->isAdmin())
                            Klik <strong>Tambah Program</strong> di atas atau butang di bawah untuk mendaftarkan program pertama.
                        @else
                            Senarai ini dikongsi untuk semua pengguna. Sila minta <strong>pentadbir</strong> mendaftarkan program melalui butang <strong>Tambah Program</strong>.
                        @endif
                    </p>
                    @if (auth()->user()?->isAdmin())
                        <button type="button" @click="open = true"
                            class="mt-6 inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700">
                            Tambah program pertama
                        </button>
                    @endif
                </div>
            @endforelse
        </div>

        @if ($events->hasPages())
            <div class="mt-8">
                {{ $events->links('vendor.pagination.glass') }}
            </div>
        @endif
    </main>

    @if (auth()->user()?->isAdmin())
        <div x-show="open"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-300"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-200"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="open = false"
                class="glass-strong w-full max-w-md overflow-hidden rounded-2xl"
                x-transition:enter="transition ease-out duration-300"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">

                <div class="flex items-center justify-between border-b border-white/40 p-6">
                    <h3 class="text-xl font-bold text-gray-900">Tambah Program</h3>
                    <button type="button" @click="open = false" class="text-gray-400 hover:text-gray-600">
                        <svg class="h-6 w-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path></svg>
                    </button>
                </div>

                <form action="{{ route('events.store') }}" method="POST" class="space-y-5 p-6">
                    @csrf
                    <div>
                        <label class="block text-sm font-medium text-gray-700">Nama Program</label>
                        <input type="text" name="name" required
                            class="glass-input mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700">Tarikh Program</label>
                        <input type="date" name="event_date" required
                            class="glass-input mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-indigo-500">
                    </div>

                    <div class="flex gap-3 pt-2">
                        <button type="button" @click="open = false"
                            class="flex-1 rounded-lg border border-gray-300 bg-red-600 px-4 py-3 font-semibold text-white transition hover:bg-red-700">
                            Batal
                        </button>
                        <button type="submit"
                            class="flex-1 rounded-lg bg-indigo-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-indigo-700">
                            Simpan Program
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div x-show="confirmOpen"
            x-cloak
            class="fixed inset-0 z-50 flex items-center justify-center bg-black/50 p-4 backdrop-blur-sm"
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0"
            x-transition:enter-end="opacity-100"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0">

            <div @click.away="confirmOpen = false"
                class="glass-strong w-full max-w-md overflow-hidden rounded-2xl"
                x-transition:enter="transition ease-out duration-200"
                x-transition:enter-start="opacity-0 scale-95"
                x-transition:enter-end="opacity-100 scale-100">

                <div class="p-6">
                    <div class="flex items-start gap-4">
                        <div class="shrink-0 rounded-full bg-red-100 p-3">
                            <svg class="h-6 w-6 text-red-600" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"></path>
                            </svg>
                        </div>
                        <div class="min-w-0">
                            <h3 class="text-lg font-bold text-gray-900">Padam program?</h3>
                            <p class="mt-1 text-sm text-gray-600">
                                Buang <span class="font-semibold text-gray-900" x-text="`&quot;${confirmName}&quot;`"></span>?
                                Semua data berkaitan program akan hilang.
                            </p>
                            <p class="mt-2 text-xs font-semibold text-red-600">Tindakan ini tidak boleh diundur.</p>
                        </div>
                    </div>

                    <div class="flex gap-3 pt-6">
                        <button type="button" @click="confirmOpen = false"
                            class="flex-1 rounded-lg border border-gray-300 px-4 py-2.5 font-semibold text-gray-700 transition hover:bg-gray-50">
                            Batal
                        </button>
                        <button type="button"
                            @click="confirmAction && confirmAction.submit(); confirmOpen = false"
                            class="flex-1 rounded-lg bg-red-600 px-4 py-2.5 font-semibold text-white shadow-md transition hover:bg-red-700">
                            Ya, padam
                        </button>
                    </div>
                </div>
            </div>
        </div>
    @endif

</body>
</html>
