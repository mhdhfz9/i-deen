<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pendaftaran {{ $kategoriType === 'kumpulan' ? 'Kumpulan' : 'Peserta' }} - {{ $kategoriLabel }} | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.theme')
</head>
@php
    $blankRow = [];
    foreach ($fields as $f) {
        $blankRow[$f] = $f === 'giliran' ? 1 : ($f === 'jantina' ? null : '');
    }
@endphp
<body class="app-body min-h-screen"
    x-data='{
        fields: @json($fields),
        blankRow: @json($blankRow),
        participants: @json($participantsPayload),
        addParticipant() {
            const nextGiliran = this.participants.length > 0
                ? Math.max(...this.participants.map(p => Number(p.giliran) || 0)) + 1
                : 1;
            const row = JSON.parse(JSON.stringify(this.blankRow));
            row.giliran = nextGiliran;
            this.participants.push(row);
        },
        removeParticipant(i) {
            this.participants.splice(i, 1);
            if (this.participants.length === 0) this.addParticipant();
        },
        toggleJantina(p, val) {
            p.jantina = (p.jantina === val) ? null : val;
        }
    }'>

    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <a href="{{ route('events.setup.hub', $event) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">&larr; Tetapan</a>
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        @if ($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-900" role="alert">
                <ul class="list-disc list-inside space-y-1">
                    @foreach ($errors->all() as $err)
                        <li>{{ $err }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <header class="mb-8">
            <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">Pendaftaran {{ $kategoriType === 'kumpulan' ? 'Kumpulan' : 'Peserta' }}</p>
            <h1 class="app-page-title">{{ $kategoriLabel }}</h1>
            <p class="mt-1 text-gray-600">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
            <p class="mt-2 text-sm text-gray-500">Lengkapkan butiran bagi setiap {{ $kategoriType === 'kumpulan' ? 'kumpulan' : 'peserta' }}. Giliran hendaklah unik.</p>
        </header>

        <form method="POST" action="{{ route('events.peserta.store', [$event, $kategori]) }}" class="space-y-6">
            @csrf

            <section class="glass rounded-2xl p-5 sm:p-6">
                <div class="flex items-center justify-between gap-3 mb-4">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Senarai {{ $kategoriType === 'kumpulan' ? 'Kumpulan' : 'Peserta' }}</h2>
                        <p class="text-sm text-gray-600">Tambah baris baru untuk setiap rekod.</p>
                    </div>
                    <button type="button" @click="addParticipant()" class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        + Tambah {{ $kategoriType === 'kumpulan' ? 'Kumpulan' : 'Peserta' }}
                    </button>
                </div>

                <div class="space-y-3">
                    <template x-for="(p, i) in participants" :key="`p-${i}`">
                        <div class="glass-soft rounded-xl p-4 space-y-3">
                            <div class="flex items-center justify-between gap-3">
                                <span class="text-xs font-semibold uppercase tracking-wide text-gray-600">
                                    {{ $kategoriType === 'kumpulan' ? 'Kumpulan' : 'Peserta' }} <span x-text="i + 1"></span>
                                </span>
                                <button
                                    type="button"
                                    @click="removeParticipant(i)"
                                    class="rounded-lg border border-red-200 px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50"
                                >
                                    Padam
                                </button>
                            </div>

                            <div class="grid grid-cols-1 sm:grid-cols-12 gap-3">
                                @foreach ($fields as $field)
                                    @php($meta = $fieldMeta[$field])
                                    @if ($meta['type'] === 'number')
                                        <div class="sm:col-span-4">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">{{ $meta['label'] }}</label>
                                            <input
                                                type="number"
                                                inputmode="numeric"
                                                min="1"
                                                max="9999"
                                                step="1"
                                                :name="`participants[${i}][{{ $field }}]`"
                                                x-model.number="p.{{ $field }}"
                                                class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm tabular-nums"
                                                placeholder="{{ $meta['placeholder'] ?? '' }}"
                                                required
                                            >
                                        </div>
                                    @elseif ($meta['type'] === 'text')
                                        <div class="{{ $field === 'nama' ? 'sm:col-span-8' : 'sm:col-span-6' }}">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">{{ $meta['label'] }}</label>
                                            <input
                                                type="text"
                                                :name="`participants[${i}][{{ $field }}]`"
                                                x-model="p.{{ $field }}"
                                                class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                                placeholder="{{ $meta['placeholder'] ?? '' }}"
                                                required
                                            >
                                        </div>
                                    @elseif ($meta['type'] === 'jantina')
                                        <div class="sm:col-span-6">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">{{ $meta['label'] }}</label>
                                            <div class="flex items-center gap-3">
                                                <label class="glass-input inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm cursor-pointer hover:bg-white/80">
                                                    <input
                                                        type="checkbox"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                        :checked="p.jantina === 'L'"
                                                        @change="toggleJantina(p, 'L')"
                                                    >
                                                    <span>Lelaki</span>
                                                </label>
                                                <label class="glass-input inline-flex items-center gap-2 rounded-lg border border-gray-300 px-3 py-2 text-sm cursor-pointer hover:bg-white/80">
                                                    <input
                                                        type="checkbox"
                                                        class="h-4 w-4 rounded border-gray-300 text-indigo-600 focus:ring-indigo-500"
                                                        :checked="p.jantina === 'P'"
                                                        @change="toggleJantina(p, 'P')"
                                                    >
                                                    <span>Perempuan</span>
                                                </label>
                                            </div>
                                            <input type="hidden" :name="`participants[${i}][jantina]`" :value="p.jantina || ''">
                                        </div>
                                    @endif
                                @endforeach
                            </div>
                        </div>
                    </template>
                </div>
            </section>

            <div class="flex gap-3">
                <a href="{{ route('events.setup.hub', $event) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
    </main>
</body>
</html>
