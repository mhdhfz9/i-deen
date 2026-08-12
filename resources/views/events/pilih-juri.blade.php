<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pilih Juri | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <!-- <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">&larr; Senarai program</a> -->
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        @if(session('status'))
            <div class="mb-6 p-4 bg-green-50 border border-green-200 text-green-700 rounded-lg text-sm">
                {{ session('status') }}
            </div>
        @endif

        <div class="mb-8">
            <h1 class="app-page-title">Pilih Peranan Juri</h1>
            <p class="app-page-meta">{{ $event->name }} &bull; {{ $event->event_date->format('d M Y') }}</p>
        </div>

        <form method="POST" action="{{ route('judge.select.store', $event) }}" class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            @csrf
            <button type="submit" name="judge_slot" value="juri_1"
                class="glass rounded-2xl p-6 text-left transition hover:-translate-y-0.5 hover:shadow-xl {{ $currentJudge === 'juri_1' ? 'ring-2 ring-indigo-500' : '' }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-wide uppercase text-indigo-600">Pilihan</p>
                        <p class="mt-2 text-xl font-bold text-gray-900">Juri 1</p>
                    </div>
                    <div id="presence-juri_1" class="flex flex-wrap justify-end gap-2">
                        @foreach(($presenceBySlot['juri_1'] ?? []) as $presence)
                            <span class="inline-flex items-center gap-1 rounded-full bg-white/80 px-2 py-1 text-[11px] font-semibold text-gray-700 ring-1 ring-indigo-100">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold uppercase text-indigo-700">
                                    {{ mb_substr($presence['name'], 0, 1) }}
                                </span>
                                <span class="max-w-[120px] truncate">{{ $presence['name'] }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>
                <!-- <p class="mt-1 text-sm text-gray-600">Masuk sebagai panel penilai pertama.</p> -->
            </button>

            <button type="submit" name="judge_slot" value="juri_2"
                class="glass rounded-2xl p-6 text-left transition hover:-translate-y-0.5 hover:shadow-xl {{ $currentJudge === 'juri_2' ? 'ring-2 ring-indigo-500' : '' }}">
                <div class="flex items-start justify-between gap-4">
                    <div>
                        <p class="text-xs font-semibold tracking-wide uppercase text-indigo-600">Pilihan</p>
                        <p class="mt-2 text-xl font-bold text-gray-900">Juri 2</p>
                    </div>
                    <div id="presence-juri_2" class="flex flex-wrap justify-end gap-2">
                        @foreach(($presenceBySlot['juri_2'] ?? []) as $presence)
                            <span class="inline-flex items-center gap-1 rounded-full bg-white/80 px-2 py-1 text-[11px] font-semibold text-gray-700 ring-1 ring-indigo-100">
                                <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold uppercase text-indigo-700">
                                    {{ mb_substr($presence['name'], 0, 1) }}
                                </span>
                                <span class="max-w-[120px] truncate">{{ $presence['name'] }}</span>
                            </span>
                        @endforeach
                    </div>
                </div>
                <!-- <p class="mt-1 text-sm text-gray-600">Masuk sebagai panel penilai kedua.</p> -->
            </button>
        </form>

        <section class="mt-10">
            <div class="glass rounded-2xl p-6">
                <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-wide text-indigo-600">Laporan</p>
                        <h2 class="mt-1 text-lg font-bold text-gray-900">Rumusan Markah</h2>
                        <!-- <p class="mt-1 text-sm text-gray-600">Lihat semua peserta &amp; kumpulan beserta markah yang diperolehi dari Juri 1 dan Juri 2 di setiap bahagian.</p> -->
                    </div>
                    <a href="{{ route('events.rumusan.show', $event) }}"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700 shrink-0">
                        Lihat Rumusan Pemarkahan
                    </a>
                </div>
            </div>
        </section>
    </main>

    <script>
        (function () {
            const presenceUrl = @js(route('judge.select.presence', $event));

            function initialFromName(name) {
                return (name || '').trim().charAt(0).toUpperCase() || '?';
            }

            function chipTemplate(person) {
                const wrap = document.createElement('span');
                wrap.className = 'inline-flex items-center gap-1 rounded-full bg-white/80 px-2 py-1 text-[11px] font-semibold text-gray-700 ring-1 ring-indigo-100';
                wrap.innerHTML = `
                    <span class="inline-flex h-5 w-5 items-center justify-center rounded-full bg-indigo-100 text-[10px] font-bold uppercase text-indigo-700">${initialFromName(person.name)}</span>
                    <span class="max-w-[120px] truncate">${person.name}</span>
                `;
                return wrap;
            }

            function renderPresence(data) {
                ['juri_1', 'juri_2'].forEach((slot) => {
                    const container = document.getElementById(`presence-${slot}`);
                    if (!container) return;

                    container.innerHTML = '';
                    const users = (data?.[slot] || []).slice(0, 4);
                    users.forEach((user) => container.appendChild(chipTemplate(user)));
                });
            }

            async function fetchPresence() {
                const response = await fetch(presenceUrl, {
                    method: 'GET',
                    headers: {
                        'Accept': 'application/json',
                        'X-Requested-With': 'XMLHttpRequest',
                    },
                    cache: 'no-store',
                });
                if (!response.ok) return;
                const payload = await response.json();
                renderPresence(payload.presence || {});
            }

            async function syncPresence() {
                await fetchPresence();
            }

            syncPresence();
            setInterval(syncPresence, 1000);

            document.addEventListener('visibilitychange', () => {
                if (!document.hidden) {
                    syncPresence();
                }
            });
        })();
    </script>
</body>
</html>
