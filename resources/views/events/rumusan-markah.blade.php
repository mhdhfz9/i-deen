<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Rumusan Markah | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <!-- <a href="{{ route('judge.select.show', $event) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">&larr; Pilih juri</a> -->
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        <header class="mb-8">
            <h1 class="app-page-title">Rumusan Markah</h1>
            <p class="mt-1 text-gray-600">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
            <p class="mt-2 text-sm text-gray-500">Senarai peserta/kumpulan dan markah yang diperolehi dari Juri 1 &amp; Juri 2 di setiap bahagian.</p>
        </header>

        @php
            $fmt = function ($v) {
                if ($v === null) return '<span class="text-gray-300">—</span>';
                $f = (float) $v;
                return rtrim(rtrim(number_format($f, 1, '.', ''), '0'), '.') ?: '0';
            };
        @endphp

        @foreach ($categories as $cat)
            <section class="mb-10">
                <div class="mb-3 flex flex-wrap items-center justify-between gap-3">
                    <div>
                        <h2 class="text-xl font-bold text-gray-900">{{ $cat['label'] }}</h2>
                        <p class="text-xs text-gray-500 mt-0.5">
                            {{ $cat['participants_count'] }} {{ $cat['mode'] === 'criteria' ? 'kumpulan' : 'peserta' }} berdaftar
                        </p>
                    </div>
                    <a href="{{ route('events.peserta.show', [$event, $cat['participant_kategori']]) }}"
                        class="text-xs font-semibold text-indigo-700 hover:text-indigo-900 underline">
                        Urus pendaftaran
                    </a>
                </div>

                @if ($cat['participants_count'] === 0)
                    <div class="glass rounded-xl px-4 py-3 text-sm text-amber-900 ring-1 ring-amber-200/60">
                        Tiada {{ $cat['mode'] === 'criteria' ? 'kumpulan' : 'peserta' }} berdaftar untuk kategori ini.
                    </div>
                @else
                    <div class="grid grid-cols-1 xl:grid-cols-2 gap-4">
                        @foreach ($cat['judges'] as $slot => $report)
                            <div class="glass rounded-2xl overflow-hidden">
                                <header class="flex items-center justify-between gap-2 bg-indigo-50/60 border-b border-white/40 px-4 py-2.5">
                                    <h3 class="text-sm font-bold text-indigo-900">{{ strtoupper(str_replace('_', ' ', $slot)) }}</h3>
                                    @if (! $report['has_setup'])
                                        <span class="text-[11px] font-semibold text-amber-700">Belum ditetapkan</span>
                                    @elseif (! $report['has_any_scores'])
                                        <span class="text-[11px] font-semibold text-gray-500">Belum ada markah</span>
                                    @endif
                                </header>

                                @if (! $report['has_setup'])
                                    <div class="px-4 py-6 text-sm text-gray-500 text-center">
                                        Tetapan pemarkahan untuk juri ini belum lengkap.
                                    </div>
                                @else
                                    <div class="overflow-x-auto">
                                        <table class="min-w-full divide-y divide-white/40 text-sm">
                                            <thead class="bg-white/30">
                                                <tr>
                                                    <th class="px-3 py-2 text-left text-[11px] font-bold uppercase tracking-wide text-gray-700 w-16">Gil.</th>
                                                    <th class="px-3 py-2 text-left text-[11px] font-bold uppercase tracking-wide text-gray-700">Nama</th>
                                                    @foreach ($report['headers'] as $h)
                                                        <th class="px-3 py-2 text-center text-[11px] font-bold uppercase tracking-wide text-gray-700 whitespace-nowrap">
                                                            {{ $h['label'] }}
                                                            <div class="text-[10px] font-medium text-gray-500">/ {{ $h['max'] }}</div>
                                                        </th>
                                                    @endforeach
                                                    <th class="px-3 py-2 text-center text-[11px] font-bold uppercase tracking-wide text-indigo-900 bg-indigo-50 whitespace-nowrap">Jumlah</th>
                                                </tr>
                                            </thead>
                                            <tbody class="divide-y divide-gray-100">
                                                @forelse ($report['rows'] as $row)
                                                    @php $p = $row['participant']; @endphp
                                                    <tr class="hover:bg-gray-50">
                                                        <td class="px-3 py-2 font-bold text-gray-900 tabular-nums">{{ $p->giliran }}</td>
                                                        <td class="px-3 py-2 text-gray-800">{{ $p->nama ?? '—' }}</td>
                                                        @foreach ($report['headers'] as $h)
                                                            <td class="px-3 py-2 text-center tabular-nums text-gray-800">{!! $fmt($row['cells'][$h['key']] ?? null) !!}</td>
                                                        @endforeach
                                                        <td class="px-3 py-2 text-center tabular-nums font-extrabold text-indigo-900 bg-indigo-50/40">
                                                            {!! $fmt($row['total']) !!}
                                                        </td>
                                                    </tr>
                                                @empty
                                                    <tr>
                                                        <td colspan="{{ 3 + count($report['headers']) }}" class="px-3 py-4 text-center text-sm text-gray-500">
                                                            Tiada data untuk dipaparkan.
                                                        </td>
                                                    </tr>
                                                @endforelse
                                            </tbody>
                                        </table>
                                    </div>
                                @endif
                            </div>
                        @endforeach
                    </div>
                @endif
            </section>
        @endforeach
    </main>
</body>
</html>
