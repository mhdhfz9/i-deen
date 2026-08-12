<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetapan - {{ $kategoriLabel }} | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen"
    @if ($setupMode === 'lagu')
    x-data='{
        tables: @json($tablesPayload),
        addTable() {
            this.tables.push({ label: "", rows: [{ perkara_dihakimi: "", wajaran: 10 }] });
        },
        removeTable(i) {
            this.tables.splice(i, 1);
            if (this.tables.length === 0) this.addTable();
        },
        addRow(ti) { this.tables[ti].rows.push({ perkara_dihakimi: "", wajaran: 10 }); },
        removeRow(ti, ri) {
            this.tables[ti].rows.splice(ri, 1);
            if (this.tables[ti].rows.length === 0) this.addRow(ti);
        }
    }'
    @else
    x-data='{
        sections: @json($sectionsPayload),
        addSection() {
            this.sections.push({ label: "", max_markah: 30, items: [""] });
        },
        removeSection(i) {
            this.sections.splice(i, 1);
            if (this.sections.length === 0) {
                this.addSection();
            }
        },
        addItem(si) { this.sections[si].items.push(""); },
        removeItem(si, ii) {
            this.sections[si].items.splice(ii, 1);
            if (this.sections[si].items.length === 0) {
                this.sections[si].items.push("");
            }
        }
    }'
    @endif
>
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
            <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">{{ strtoupper(str_replace('_', ' ', $judgeSlot)) }}</p>
            <h1 class="app-page-title">{{ $kategoriLabel }}</h1>
            <p class="mt-1 text-gray-600">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
            @if ($setupMode === 'lagu')
                <p class="mt-2 text-sm text-gray-500">Cipta satu atau lebih <strong>jadual pemarkahan</strong> bernama. Setiap jadual mengandungi senarai perkara yang dihakimi dan wajaran markah bagi setiap baris.</p>
            @else
                <p class="mt-2 text-sm text-gray-500">Tetapkan <strong>Bahagian</strong> pemarkahan, senarai perkara yang dihakimi, dan <strong>wajaran markah</strong> (markah penuh) bagi setiap bahagian.</p>
            @endif
        </header>

        @if ($setupMode === 'lagu')
            <form method="POST" action="{{ route('events.setup.store', [$event, $judgeSlot, $kategori]) }}" class="space-y-6">
                @csrf

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Senarai Bahagian Pemarkahan</h2>
                        <p class="text-sm text-gray-600">Setiap jadual bernama akan dipaparkan berasingan pada borang pemarkahan.</p>
                    </div>
                    <button type="button" @click="addTable()" class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        + Tambah Bahagian
                    </button>
                </div>

                <template x-for="(table, ti) in tables" :key="`table-${ti}`">
                    <section class="glass rounded-2xl p-5 sm:p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 mb-4">
                            <div class="sm:col-span-9">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Jadual</label>
                                <input
                                    type="text"
                                    :name="`tables[${ti}][label]`"
                                    x-model="table.label"
                                    placeholder="Contoh: Lagu, Lirik, Persembahan..."
                                    class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                    required
                                >
                            </div>
                            <div class="sm:col-span-3 flex sm:items-end">
                                <button
                                    type="button"
                                    @click="removeTable(ti)"
                                    class="w-full rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                                >
                                    Buang Jadual
                                </button>
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="flex items-center justify-between gap-3 mb-2">
                                <h3 class="text-sm font-semibold text-gray-800">Perkara Yang Dihakimi</h3>
                                <button
                                    type="button"
                                    @click="addRow(ti)"
                                    class="rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800"
                                >
                                    + Tambah Baris
                                </button>
                            </div>

                            <div class="space-y-2">
                                <template x-for="(row, ri) in table.rows" :key="`t-${ti}-row-${ri}`">
                                    <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 rounded-xl glass-soft p-3">
                                        <div class="sm:col-span-8">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Perkara dihakimi</label>
                                            <input
                                                type="text"
                                                :name="`tables[${ti}][rows][${ri}][perkara_dihakimi]`"
                                                x-model="row.perkara_dihakimi"
                                                class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                                placeholder="Contoh: Suara, Fasahah, Makna..."
                                                required
                                            >
                                        </div>
                                        <div class="sm:col-span-3">
                                            <label class="block text-xs font-medium text-gray-700 mb-1">Wajaran Markah</label>
                                            <input
                                                type="number"
                                                min="1"
                                                max="1000"
                                                :name="`tables[${ti}][rows][${ri}][wajaran]`"
                                                x-model.number="row.wajaran"
                                                class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                                required
                                            >
                                        </div>
                                        <div class="sm:col-span-1 flex sm:justify-end sm:items-end">
                                            <button
                                                type="button"
                                                @click="removeRow(ti, ri)"
                                                class="w-full sm:w-auto rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                                            >
                                                Padam
                                            </button>
                                        </div>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </section>
                </template>

                <div class="flex gap-3">
                    <a href="{{ route('events.setup.hub', $event) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        @else
            <form method="POST" action="{{ route('events.setup.store', [$event, $judgeSlot, $kategori]) }}" class="space-y-8">
                @csrf

                <div class="flex items-center justify-between gap-3">
                    <div>
                        <h2 class="text-lg font-bold text-gray-900">Senarai Bahagian Pemarkahan</h2>
                        <p class="text-sm text-gray-600">Setiap bahagian mempunyai nama, senarai perkara yang dihakimi, dan wajaran markah tersendiri.</p>
                    </div>
                    <button type="button" @click="addSection()" class="rounded-lg bg-indigo-600 px-3 py-2 text-sm font-semibold text-white hover:bg-indigo-700">
                        + Tambah Bahagian
                    </button>
                </div>

                <template x-for="(section, si) in sections" :key="`section-${si}`">
                    <section class="glass rounded-2xl p-5 sm:p-6">
                        <div class="grid grid-cols-1 sm:grid-cols-12 gap-3 mb-4">
                            <div class="sm:col-span-7">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Nama Bahagian</label>
                                <input
                                    type="text"
                                    :name="`sections[${si}][label]`"
                                    x-model="section.label"
                                    placeholder="Contoh: Tajwid, Fasahah, Suara..."
                                    class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                    required
                                >
                            </div>
                            <div class="sm:col-span-3">
                                <label class="block text-xs font-medium text-gray-700 mb-1">Wajaran Markah (Markah Penuh)</label>
                                <input
                                    type="number"
                                    min="1"
                                    max="200"
                                    :name="`sections[${si}][max_markah]`"
                                    x-model.number="section.max_markah"
                                    class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                    required
                                >
                            </div>
                            <div class="sm:col-span-2 flex sm:items-end">
                                <button
                                    type="button"
                                    @click="removeSection(si)"
                                    class="w-full rounded-lg border border-red-200 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-50"
                                >
                                    Buang Bahagian
                                </button>
                            </div>
                        </div>

                        <div class="mt-2">
                            <div class="flex items-center justify-between gap-3 mb-2">
                                <h3 class="text-sm font-semibold text-gray-800">Perkara yang dihakimi</h3>
                                <button
                                    type="button"
                                    @click="addItem(si)"
                                    class="rounded-lg bg-gray-900 px-3 py-1.5 text-xs font-semibold text-white hover:bg-gray-800"
                                >
                                    + Tambah Perkara
                                </button>
                            </div>
                            <div class="space-y-2">
                                <template x-for="(item, ii) in section.items" :key="`s-${si}-item-${ii}`">
                                    <div class="flex gap-2">
                                        <input
                                            type="text"
                                            :name="`sections[${si}][items][${ii}]`"
                                            x-model="section.items[ii]"
                                            class="glass-input flex-1 rounded-lg border border-gray-300 px-3 py-2 text-sm"
                                            placeholder="Perkara..."
                                        >
                                        <button
                                            type="button"
                                            @click="removeItem(si, ii)"
                                            class="shrink-0 rounded-lg border border-red-200 px-3 text-xs font-semibold text-red-600 hover:bg-red-50"
                                        >
                                            Padam
                                        </button>
                                    </div>
                                </template>
                            </div>
                        </div>
                    </section>
                </template>

                <div class="flex gap-3">
                    <a href="{{ route('events.setup.hub', $event) }}" class="inline-flex items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                    <button type="submit" class="inline-flex items-center justify-center rounded-lg bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-indigo-700">Simpan</button>
                </div>
            </form>
        @endif
    </main>
</body>
</html>
