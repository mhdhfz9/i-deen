<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $label }} - Pemarkahan | {{ config('app.name') }}</title>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://unpkg.com/alpinejs@3.x.x/dist/cdn.min.js"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">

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

        <header class="mb-10">
            <p class="app-page-meta">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
            <h1 class="app-page-title mt-2">Pemarkahan — {{ $label }}</h1>
        </header>

        @if ($needsSetup)
            <div class="mb-8 rounded-xl border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-950" role="status">
                <p>Tetapan pemarkahan untuk juri ini belum lengkap. Sila tetapkan senarai perkara dan wajaran markah.</p>
                <a href="{{ $setupUrl }}" class="mt-2 inline-block font-semibold text-amber-900 underline">Buka tetapan pemarkahan &rarr;</a>
            </div>
        @endif

        <section class="glass mb-10 rounded-2xl p-4 sm:p-6">
            @if ($participants->isEmpty())
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                    <p class="text-sm text-amber-900">Tiada kumpulan berdaftar untuk Lagu Ketuhanan. Sila daftar kumpulan dahulu.</p>
                    <a href="{{ $pesertaSetupUrl }}" class="inline-flex items-center justify-center rounded-lg bg-amber-500 px-3 py-1.5 text-xs font-semibold text-white hover:bg-amber-600">
                        Daftar Kumpulan
                    </a>
                </div>
            @else
                <form method="GET" action="{{ route('pemarkahan.show', [$event, $kategori]) }}" class="flex flex-col sm:flex-row sm:items-end gap-3">
                    <div class="flex-1">
                        <label for="giliran" class="block text-xs font-bold uppercase tracking-wide text-gray-700 mb-1">Giliran Kumpulan</label>
                        <select
                            id="giliran"
                            name="giliran"
                            onchange="this.form.submit()"
                            class="glass-input w-full rounded-lg border border-gray-300 px-3 py-2 text-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                            <option value="">— Pilih giliran kumpulan —</option>
                            @foreach ($participants as $p)
                                <option value="{{ $p->giliran }}" @selected($selectedParticipant?->id === $p->id)>
                                    Giliran {{ $p->giliran }}@if ($p->nama) — {{ $p->nama }}@endif
                                </option>
                            @endforeach
                        </select>
                    </div>
                </form>

                @if ($selectedParticipant)
                    <div class="mt-4 rounded-xl glass-soft px-4 py-3 ring-1 ring-indigo-200/60">
                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-800">Butiran Kumpulan</p>
                        <dl class="mt-2 grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-3 text-sm">
                            <div>
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Giliran</dt>
                                <dd class="mt-0.5 font-bold text-gray-900 tabular-nums">{{ $selectedParticipant->giliran }}</dd>
                            </div>
                            <div class="sm:col-span-2">
                                <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">Nama Kumpulan</dt>
                                <dd class="mt-0.5 font-semibold text-gray-900">{{ $selectedParticipant->nama ?? '—' }}</dd>
                            </div>
                            @if ($selectedParticipant->ptj)
                                <div>
                                    <dt class="text-[11px] font-semibold uppercase tracking-wide text-gray-500">PTJ</dt>
                                    <dd class="mt-0.5 text-gray-900">{{ $selectedParticipant->ptj }}</dd>
                                </div>
                            @endif
                        </dl>
                    </div>
                @else
                    <p class="mt-3 text-xs text-gray-500">Sila pilih giliran kumpulan di atas untuk mula memberikan markah.</p>
                @endif
            @endif
        </section>

        @php
            $blockScoring = $needsSetup || $participants->isEmpty() || ! $selectedParticipant;
            $initialMarks = [];
            $grandMax = 0;
            foreach ($tables as $t) {
                foreach ($t['items'] as $cr) {
                    $v = $valueByCriterionId->get($cr->id);
                    $initialMarks[$cr->id] = $v?->markah !== null ? (int) $v->markah : null;
                    $grandMax += (int) $cr->wajaran;
                }
            }
        @endphp

        <form method="POST" action="{{ route('pemarkahan.values.save', [$event, $kategori]) }}" class="space-y-12"
              x-data="laguScoring({ marks: @js($initialMarks) })">
            @csrf
            @if ($selectedParticipant)
                <input type="hidden" name="participant_id" value="{{ $selectedParticipant->id }}">
            @endif

            <div @class(['space-y-12', 'opacity-60 pointer-events-none select-none' => $blockScoring])>

            @php
                $globalIndex = 0;
            @endphp

            @forelse ($tables as $table)
                @php
                    $tableTotal = $table['items']->sum('wajaran');
                    $tableIds = $table['items']->pluck('id')->all();
                @endphp
                <section class="glass rounded-2xl overflow-hidden shadow-sm">
                    <header class="flex flex-wrap items-center justify-between gap-2 border-b border-white/40 bg-white/40 px-4 py-3.5 sm:px-5">
                        <h2 class="text-base font-bold text-gray-900">{{ $table['label'] }}</h2>
                        <div class="flex flex-wrap items-center gap-3 text-xs font-medium text-gray-600">
                            <span>Wajaran: <span class="tabular-nums">{{ $tableTotal }}</span></span>
                            <span class="inline-flex items-center gap-1 rounded-full bg-indigo-100 px-2.5 py-1 text-indigo-900">
                                Jumlah markah:
                                <span class="tabular-nums font-bold" x-text="sectionTotal(@js($tableIds))">0</span>
                                <span class="text-indigo-700">/ {{ $tableTotal }}</span>
                            </span>
                        </div>
                    </header>
                    <div class="overflow-x-auto pb-6 sm:pb-7">
                        <table class="min-w-full divide-y divide-white/40">
                            <thead class="bg-white/20">
                                <tr>
                                    <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-700 sm:px-5">Perkara Yang Dihakimi</th>
                                    <th class="w-28 px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-700 sm:px-5">Wajaran Markah</th>
                                    <th class="px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-700 sm:px-5">Catatan</th>
                                    <th class="w-32 px-4 py-3.5 text-left text-xs font-bold uppercase tracking-wide text-gray-700 sm:px-5">Markah</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-white/30">
                                @foreach ($table['items'] as $criterion)
                                    @php
                                        $i = $globalIndex++;
                                        $val = $valueByCriterionId->get($criterion->id);
                                        $savedCatatan = old('criteria.'.$i.'.catatan', $val?->catatan ?? '');
                                        $savedMarkah = old('criteria.'.$i.'.markah', $val?->markah);
                                    @endphp
                                    <tr class="align-top">
                                        <td class="px-4 py-3.5 text-sm font-medium text-gray-900 sm:px-5">
                                            <input type="hidden" name="criteria[{{ $i }}][id]" value="{{ $criterion->id }}">
                                            {{ $criterion->perkara_dihakimi }}
                                        </td>
                                        <td class="px-4 py-3.5 text-sm text-gray-700 tabular-nums sm:px-5">{{ $criterion->wajaran }}</td>
                                        <td class="px-4 py-3.5 sm:px-5">
                                            <textarea
                                                name="criteria[{{ $i }}][catatan]"
                                                rows="2"
                                                class="glass-input w-full min-w-[220px] rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500"
                                                placeholder="Catatan..."
                                                @if($needsSetup) disabled @endif
                                            >{{ $savedCatatan }}</textarea>
                                        </td>
                                        <td class="px-4 py-3.5 sm:px-5">
                                            <input
                                                type="number"
                                                min="0"
                                                max="{{ $criterion->wajaran }}"
                                                step="1"
                                                name="criteria[{{ $i }}][markah]"
                                                value="{{ $savedMarkah }}"
                                                x-model.number="marks[{{ $criterion->id }}]"
                                                class="glass-input w-28 rounded-lg border border-gray-300 px-3 py-2 text-sm shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 tabular-nums"
                                                placeholder="0"
                                                @if($needsSetup) disabled @endif
                                            >
                                            <p class="mt-1 text-[11px] text-gray-500">Maks {{ $criterion->wajaran }}</p>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </section>
            @empty
                <section class="glass rounded-2xl px-4 py-6 text-center text-sm text-gray-500">
                    Belum ada jadual pemarkahan yang ditetapkan.
                </section>
            @endforelse

            </div>

            <section class="glass rounded-2xl ring-2 ring-indigo-300 px-5 py-6 sm:px-6 shadow-sm">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-700">Jumlah Markah Keseluruhan</p>
                        @if ($selectedParticipant)
                            <p class="mt-0.5 text-xs text-gray-600">
                                Giliran {{ $selectedParticipant->giliran }}@if ($selectedParticipant->nama) &bull; {{ $selectedParticipant->nama }}@endif
                                &bull; {{ strtoupper(str_replace('_', ' ', $judgeSlot)) }}
                            </p>
                        @else
                            <p class="mt-0.5 text-xs text-gray-500">Pilih giliran kumpulan untuk mula.</p>
                        @endif
                    </div>
                    <div class="flex items-baseline gap-2 tabular-nums">
                        <span class="text-4xl font-extrabold text-indigo-700" x-text="grandTotal">0</span>
                        <span class="text-lg font-semibold text-gray-500">/ {{ $grandMax }}</span>
                    </div>
                </div>
                <div class="mt-3 h-2 w-full overflow-hidden rounded-full bg-indigo-100">
                    <div class="h-full bg-indigo-600 transition-all" :style="`width: ${grandPercent}%`"></div>
                </div>
            </section>

            <div class="glass flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 rounded-2xl px-5 py-5 sm:px-6 shadow-sm">
                <p class="text-sm text-gray-700">
                    @if ($participants->isEmpty())
                        Sila daftar kumpulan dahulu sebelum memberi markah.
                    @elseif (! $selectedParticipant)
                        Sila pilih giliran kumpulan di atas sebelum menyimpan pemarkahan.
                    @else
                        Simpan semua nilai pemarkahan untuk {{ strtoupper(str_replace('_', ' ', $judgeSlot)) }} (Giliran {{ $selectedParticipant->giliran }}).
                    @endif
                </p>
                <button
                    type="submit"
                    @if($blockScoring) disabled @endif
                    class="inline-flex justify-center rounded-xl bg-indigo-600 px-6 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700 disabled:cursor-not-allowed disabled:opacity-50"
                >
                    Simpan pemarkahan
                </button>
            </div>
        </form>
    </main>

    <script>
        function laguScoring(init) {
            const grandMax = {{ $grandMax }};
            return {
                marks: init.marks || {},
                sectionTotal(ids) {
                    let sum = 0;
                    for (const id of ids) {
                        const v = this.marks[id];
                        if (v !== null && v !== '' && !isNaN(v)) sum += Number(v);
                    }
                    return sum;
                },
                get grandTotal() {
                    let sum = 0;
                    for (const id in this.marks) {
                        const v = this.marks[id];
                        if (v !== null && v !== '' && !isNaN(v)) sum += Number(v);
                    }
                    return sum;
                },
                get grandPercent() {
                    if (!grandMax) return 0;
                    const pct = (this.grandTotal / grandMax) * 100;
                    return Math.max(0, Math.min(100, pct));
                },
            };
        }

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