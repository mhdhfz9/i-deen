<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tetapan | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <!-- <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">← Senarai program</a> -->
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900" role="status">
                {{ session('status') }}
            </div>
        @endif

        <header class="mb-8">
            <h1 class="app-page-title">Tetapan Pemarkahan dan Peserta</h1>
            <p class="mt-1 text-gray-600">{{ $event->name }} · {{ $event->event_date->format('d M Y') }}</p>
            <!-- <p class="mt-3 text-sm text-gray-600">Sediakan tetapan <strong>berasingan</strong> untuk <strong>Juri 1</strong> dan <strong>Juri 2</strong>.</p> -->
        </header>

        @php
            $kategoriList = [
                'tilawah' => 'Tilawah (Negeri & Puspen)',
                'hafazan' => 'Hafazan (Negeri & Puspen)',
                'lagu-ketuhanan' => 'Lagu Ketuhanan',
            ];
        @endphp

        <div class="glass overflow-x-auto rounded-2xl">
            <table class="min-w-full divide-y divide-white/40 text-sm">
                <thead class="bg-white/40">
                    <tr>
                        <th class="px-4 py-3 text-left font-bold text-gray-700">Kategori</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Juri 1</th>
                        <th class="px-4 py-3 text-center font-bold text-gray-700">Juri 2</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-white/30">
                    @foreach ($kategoriList as $slug => $title)
                        <tr>
                            <td class="px-4 py-3 font-medium text-gray-900">{{ $title }}</td>
                            @foreach (['juri_1', 'juri_2'] as $slot)
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('events.setup.show', [$event, $slot, $slug]) }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-100">
                                        Tetapkan
                                    </a>
                                </td>
                            @endforeach
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        

        @php
            $pesertaKategoriList = [
                ['slug' => 'tilawah-negeri', 'title' => 'Tilawah Negeri', 'type' => 'peserta'],
                ['slug' => 'tilawah-puspen', 'title' => 'Tilawah Puspen', 'type' => 'peserta'],
                ['slug' => 'hafazan-negeri', 'title' => 'Hafazan Negeri', 'type' => 'peserta'],
                ['slug' => 'hafazan-puspen', 'title' => 'Hafazan Puspen', 'type' => 'peserta'],
                ['slug' => 'kumpulan-lagu-ketuhanan', 'title' => 'Kumpulan Lagu Ketuhanan', 'type' => 'kumpulan'],
            ];
        @endphp

        <section class="mt-10">
            <header class="mb-4">
                <h2 class="text-xl font-bold text-gray-900">Pendaftaran Peserta</h2>
                <!-- <p class="mt-1 text-sm text-gray-600">Daftarkan peserta dan kumpulan mengikut kategori acara.</p> -->
            </header>

            <div class="glass overflow-x-auto rounded-2xl">
                <table class="min-w-full divide-y divide-white/40 text-sm">
                    <thead class="bg-white/40">
                        <tr>
                            <th class="px-4 py-3 text-left font-bold text-gray-700">Kategori</th>
                            <th class="px-4 py-3 text-center font-bold text-gray-700 w-32">Jenis</th>
                            <th class="px-4 py-3 text-center font-bold text-gray-700 w-44">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-white/30">
                        @foreach ($pesertaKategoriList as $row)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $row['title'] }}</td>
                                <td class="px-4 py-3 text-center">
                                    @if ($row['type'] === 'kumpulan')
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 border border-emerald-200">Kumpulan</span>
                                    @else
                                        <span class="inline-flex items-center rounded-full bg-emerald-50 px-2.5 py-0.5 text-xs font-semibold text-emerald-800 border border-emerald-200">Individu</span>
                                    @endif
                                </td>
                                <td class="px-4 py-3 text-center">
                                    <a href="{{ route('events.peserta.show', [$event, $row['slug']]) }}"
                                        class="inline-flex items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 px-3 py-1.5 text-xs font-semibold text-indigo-800 hover:bg-indigo-100">
                                        {{ $row['type'] === 'kumpulan' ? 'Daftar Kumpulan' : 'Daftar Peserta' }}
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </section>
        <p class="mt-6 text-sm text-gray-500">Selepas selesai, kembali ke senarai program dan pilih <strong>Lihat</strong> untuk memilih juri, kemudian buka senarai acara seperti biasa.</p>
    </main>
</body>
</html>
