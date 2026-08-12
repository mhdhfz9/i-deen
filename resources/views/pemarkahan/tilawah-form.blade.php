<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ $label }} - Pemarkahan | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('tilawahPemarkahan', (sectionsConfig, initialValues) => ({
                sections: sectionsConfig.map(s => {
                    const max = parseInt(s.max_markah, 10) || 0;
                    const rawMarkah = (() => {
                        const v = initialValues?.[s.section_key]?.markah;
                        if (v === null || v === undefined || v === '') return null;
                        const n = parseFloat(String(v));
                        return Number.isNaN(n) ? null : n;
                    })();
                    // Selected button: 'penuh' jika markah === max, jika tidak (markah + 1)
                    const selected = rawMarkah === null
                        ? null
                        : (rawMarkah === max ? 'penuh' : rawMarkah + 1);

                    // Butang menurun dari max sehingga 1 dengan langkah 0.5 (tiada 0 / 0.5)
                    const marks = [];
                    const count = Math.max(0, max * 2 - 1);
                    for (let i = 0; i < count; i++) {
                        marks.push((max * 2 - i) / 2);
                    }

                    return {
                        section_key: s.section_key,
                        label: s.label,
                        max_markah: max,
                        catatan: (initialValues?.[s.section_key]?.catatan) ?? '',
                        selected: selected,
                        markah: rawMarkah,
                        marks: marks,
                    };
                }),
                saving: false,
                pilih(si, value) {
                    const s = this.sections[si];
                    s.selected = value;
                    if (value === 'penuh') {
                        s.markah = s.max_markah;
                    } else {
                        // Potongan tetap: markah diperoleh = nilai butang - 1
                        s.markah = Math.round((value - 1) * 2) / 2;
                    }
                },
                fmt(v) {
                    if (v === null || v === undefined) return '';
                    return Number.isInteger(v) ? String(v) : (Math.round(v * 2) / 2).toString();
                },
                get jumlahMarkah() {
                    if (this.sections.some(s => s.markah === null)) return null;
                    const sum = this.sections.reduce((a, s) => a + (s.markah || 0), 0);
                    return Math.round(sum * 2) / 2;
                },
                get semuaDilengkapkan() {
                    return this.sections.length > 0 && this.sections.every(s => s.markah !== null);
                },
                submitSections() {
                    this.saving = true;
                    try {
                        const form = this.$refs.sectionSaveForm;
                        form.querySelectorAll('input.dynamic-section-field').forEach(el => el.remove());
                        this.sections.forEach(s => {
                            const catEl = document.createElement('input');
                            catEl.type = 'hidden';
                            catEl.className = 'dynamic-section-field';
                            catEl.name = `sections[${s.section_key}][catatan]`;
                            catEl.value = s.catatan ?? '';
                            form.appendChild(catEl);

                            const mEl = document.createElement('input');
                            mEl.type = 'hidden';
                            mEl.className = 'dynamic-section-field';
                            mEl.name = `sections[${s.section_key}][markah]`;
                            mEl.value = s.markah === null ? '' : String(s.markah);
                            form.appendChild(mEl);
                        });
                        form.submit();
                    } catch (e) {
                        this.saving = false;
                    }
                },
            }));
        });
    </script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
</head>
<body
    class="app-body min-h-screen"
    x-data="tilawahPemarkahan(@js($sections ?? []), @js($sectionValues ?? []))"
>
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <!-- <a href="{{ route('senarai-acara', $event) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">&larr; Senarai acara</a> -->
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        @if (session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                {{ session('success') }}
            </div>
        @endif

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
            <p class="app-page-meta">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
            <h1 class="app-page-title mt-2">Pemarkahan — {{ $label }}</h1>
            <p class="mt-2 inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700">{{ strtoupper(str_replace('_', ' ', $judgeSlot)) }} aktif</p>
        </header>

        @if (empty($sections))
            <div class="mb-8 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">
                <p>Belum ada bahagian untuk juri ini. Sila tetapkan di halaman tetapan pemarkahan.</p>
                <a href="{{ $setupUrl }}" class="mt-2 inline-block font-semibold text-amber-900 underline">Buka tetapan &rarr;</a>
            </div>
        @endif

        @if (isset($participants))
            <section class="glass mb-10 rounded-2xl p-4 sm:p-6">
                @if ($participants->isEmpty())
                    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                        <p class="text-sm text-amber-900">Tiada peserta berdaftar untuk kategori ini. Sila daftar peserta dahulu.</p>
                    </div>
                @else
                    <form method="GET" action="{{ route('pemarkahan.show', [$event, $kategori]) }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
                        <div class="flex-1">
                            <label for="giliran" class="block text-xs font-bold uppercase tracking-wide text-gray-700 mb-1">Giliran Peserta</label>
                            <select
                                id="giliran"
                                name="giliran"
                                onchange="this.form.submit()"
                                class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                            >
                                <option value="">— Pilih giliran —</option>
                                @foreach ($participants as $p)
                                    <option value="{{ $p->giliran }}" @selected($selectedParticipant?->id === $p->id)>
                                        Giliran {{ $p->giliran }}@if ($p->nama) — {{ $p->nama }}@endif
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    </form>

                    @if ($selectedParticipant)
                        <div class="mt-6 rounded-xl glass-soft px-4 py-4 ring-1 ring-indigo-200/60 sm:px-5">
                            <p class="text-xs font-bold uppercase tracking-wide text-indigo-800">Butiran Peserta</p>
                            <dl class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Giliran</dt>
                                    <dd class="mt-0.5 font-bold text-gray-900 tabular-nums">{{ $selectedParticipant->giliran }}</dd>
                                </div>
                                <div class="sm:col-span-2">
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Nama</dt>
                                    <dd class="mt-0.5 font-semibold text-gray-900">{{ $selectedParticipant->nama ?? '—' }}</dd>
                                </div>
                                @if ($selectedParticipant->aadk_negeri)
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">AADK Negeri</dt>
                                        <dd class="mt-0.5 text-gray-900">{{ $selectedParticipant->aadk_negeri }}</dd>
                                    </div>
                                @endif
                                @if ($selectedParticipant->jantina)
                                    <div>
                                        <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Jantina</dt>
                                        <dd class="mt-0.5 text-gray-900">{{ $selectedParticipant->jantina === 'L' ? 'Lelaki' : 'Perempuan' }}</dd>
                                    </div>
                                @endif
                            </dl>
                        </div>
                    @else
                        <p class="mt-3 text-xs text-gray-500">Sila pilih giliran peserta di atas untuk mula memberikan markah.</p>
                    @endif
                @endif
            </section>
        @endif

        <form
            x-ref="sectionSaveForm"
            method="POST"
            action="{{ route('pemarkahan.sections.save', [$event, $kategori]) }}"
            class="hidden"
            aria-hidden="true"
        >
            @csrf
            @if (isset($selectedParticipant) && $selectedParticipant)
                <input type="hidden" name="participant_id" value="{{ $selectedParticipant->id }}">
            @endif
        </form>

        @php
            $hasParticipantConcept = isset($participants);
            $blockScoring = $hasParticipantConcept && ! (isset($selectedParticipant) && $selectedParticipant);
        @endphp

        <div @class(['space-y-10', 'opacity-60 pointer-events-none select-none' => $blockScoring])>
        @foreach ($sections as $section)
            @php $sk = $section['section_key']; @endphp
            <section class="glass rounded-2xl overflow-hidden shadow-sm">
                <div class="flex items-center justify-between gap-3 border-b border-white/40 bg-indigo-50/60 px-4 py-3 sm:px-5">
                    <h2 class="text-sm font-bold text-indigo-900">{{ $section['label'] }}</h2>
                    <span class="text-xs font-semibold text-indigo-700">Maks: {{ $section['max_markah'] }}</span>
                </div>
                <div class="grid grid-cols-1 gap-0 lg:grid-cols-3 lg:divide-x lg:divide-white/40">
                    <div class="p-5 lg:p-7">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Senarai</h3>
                        <ol class="list-decimal list-inside space-y-2 text-sm text-gray-800 leading-relaxed">
                            @forelse ($section['items'] as $item)
                                <li>{{ $item->perkara_dihakimi }}</li>
                            @empty
                                <li class="list-none text-gray-500 pl-0">-</li>
                            @endforelse
                        </ol>
                    </div>
                    <div class="border-t border-white/40 p-5 lg:border-t-0 lg:p-7">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wide mb-3">Catatan Kesalahan</h3>
                        <textarea
                            rows="12"
                            x-model="sections[{{ $loop->index }}].catatan"
                            class="glass-input w-full rounded-xl border border-gray-300 px-3 py-2.5 text-sm text-gray-800 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                            placeholder="Catat kesalahan di sini..."
                        ></textarea>
                    </div>
                    <div class="border-t border-white/40 bg-white/20 p-5 lg:border-t-0 lg:p-7">
                        <h3 class="text-sm font-bold text-gray-900 mb-1">Potongan Markah</h3>
                        <p class="text-xs text-gray-600 mb-3">Maks {{ $section['max_markah'] }} &bull; {{ $section['max_markah'] }} hingga 1 (langkah 0.5) &bull; markah diperoleh = butang &minus; 1</p>

                        <button
                            type="button"
                            @click="pilih({{ $loop->index }}, 'penuh')"
                            class="w-full mb-3 rounded-lg py-2 text-sm font-bold border transition focus:outline-none focus:ring-2 focus:ring-emerald-500 focus:ring-offset-1"
                            :class="sections[{{ $loop->index }}].selected === 'penuh' ? 'bg-emerald-600 text-white border-emerald-600 shadow' : 'bg-white text-emerald-700 border-emerald-300 hover:bg-emerald-50'"
                        >
                            Markah Penuh
                        </button>

                        <div class="grid grid-cols-5 gap-2 sm:grid-cols-6 sm:gap-2.5">
                            <template x-for="m in sections[{{ $loop->index }}].marks" :key="'{{ $sk }}-' + m">
                                <button
                                    type="button"
                                    @click="pilih({{ $loop->index }}, m)"
                                    class="min-h-[2.25rem] rounded-lg text-xs sm:text-sm font-semibold border transition tabular-nums focus:outline-none focus:ring-2 focus:ring-indigo-500 focus:ring-offset-1"
                                    :class="sections[{{ $loop->index }}].selected === m ? 'bg-indigo-600 text-white border-indigo-600 shadow' : 'bg-white text-gray-800 border-gray-200 hover:border-indigo-300 hover:bg-indigo-50'"
                                    x-text="fmt(m)"
                                ></button>
                            </template>
                        </div>

                        <div class="mt-4 pt-4 border-t border-gray-200">
                            <p class="text-sm font-medium text-gray-700">Markah yang diperolehi</p>
                            <p class="mt-1 text-2xl font-extrabold text-indigo-700 tabular-nums" x-cloak>
                                <span x-show="sections[{{ $loop->index }}].markah !== null" x-text="fmt(sections[{{ $loop->index }}].markah)"></span>
                                <span x-show="sections[{{ $loop->index }}].markah === null" class="text-gray-400 font-normal text-base">- Pilih markah</span>
                            </p>
                        </div>
                    </div>
                </div>
            </section>
        @endforeach

        @if (!empty($sections))
            <section
                class="glass rounded-2xl px-6 py-6 ring-2 ring-indigo-300 sm:px-7"
                aria-live="polite"
            >
                <p class="text-xs font-bold uppercase tracking-[0.15em] text-indigo-800">Jumlah Markah</p>
                <p
                    class="mt-4 text-4xl font-black text-indigo-900 tabular-nums tracking-tight"
                    x-cloak
                    x-text="semuaDilengkapkan ? fmt(jumlahMarkah) : '-'"
                ></p>
                <p class="mt-2 text-xs text-gray-600" x-show="!semuaDilengkapkan" x-cloak>
                    Lengkapkan pemilihan markah untuk semua bahagian untuk melihat jumlah.
                </p>
            </section>

            <div class="glass flex flex-col gap-4 rounded-2xl px-5 py-5 sm:flex-row sm:items-center sm:justify-between sm:px-6">
                <p class="text-sm text-gray-600">
                    @if ($blockScoring)
                        Sila pilih giliran peserta di atas sebelum menyimpan pemarkahan.
                    @else
                        Simpan catatan dan markah ke pangkalan data untuk {{ strtoupper(str_replace('_', ' ', $judgeSlot)) }}@if (isset($selectedParticipant) && $selectedParticipant)&nbsp;(Giliran {{ $selectedParticipant->giliran }})@endif.
                    @endif
                </p>
                <button
                    type="button"
                    class="inline-flex justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700 disabled:opacity-60 disabled:cursor-not-allowed"
                    @click="submitSections()"
                    :disabled="saving || {{ $blockScoring ? 'true' : 'false' }}"
                    x-text="saving ? 'Menyimpan...' : 'Simpan pemarkahan'"
                ></button>
            </div>
        @endif
        </div>
    </main>

    <script>
        (function () {
            const judgeSlot = @js($judgeSlot);
            const heartbeatUrl = @js(route('judge.select.heartbeat', $event));
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');

            if (!judgeSlot || !csrfToken) return;

            async function heartbeat() {
                if (document.hidden) return;

                try {
                    await fetch(heartbeatUrl, {
                        method: 'POST',
                        headers: {
                            'Content-Type': 'application/json',
                            'Accept': 'application/json',
                            'X-CSRF-TOKEN': csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({ judge_slot: judgeSlot }),
                    });
                } catch (_) {}
            }

            heartbeat();
            setInterval(heartbeat, 1000);

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) heartbeat();
            });
        })();
    </script>
</body>
</html>
