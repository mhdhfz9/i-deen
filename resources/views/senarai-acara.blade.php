<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Senarai Kategori Pemarkahan | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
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

        <div class="mb-8">
            <h1 class="app-page-title">Senarai Kategori Pemarkahan</h1>
            <p class="app-page-meta">{{ $event->name }}</p>
            <p class="app-page-desc">{{ $event->event_date->format('d M Y') }}</p>
            <!-- <div class="mt-3 flex flex-wrap items-center gap-3">
                <span class="inline-flex items-center rounded-full bg-indigo-50 px-3 py-1 text-xs font-semibold uppercase tracking-wide text-indigo-700">
                    {{ strtoupper(str_replace('_', ' ', $judgeSlot)) }} aktif
                </span>
                <a href="{{ route('judge.select.show', $event) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800">Tukar Juri</a>
                @if (auth()->user()?->isAdmin())
                    <a href="{{ route('events.setup.hub', $event) }}" class="text-sm font-medium text-slate-600 hover:text-slate-900">Tetapan pemarkahan</a>
                @endif
            </div> -->
        </div>

        <!-- <p class="text-sm text-gray-600 mb-6">Pilih kategori untuk meneruskan ke halaman pemarkahan. Tetapan Tilawah / Hafazan adalah <strong>sama</strong> untuk Negeri dan Puspen; berbeza antara Juri 1 dan Juri 2.</p> -->

        <div class="space-y-4">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('pemarkahan.show', [$event, 'tilawah-negeri']) }}"
                    class="glass inline-flex justify-center items-center px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition text-center">
                    Tilawah Negeri
                </a>
                <a href="{{ route('pemarkahan.show', [$event, 'tilawah-puspen']) }}"
                    class="glass inline-flex justify-center items-center px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition text-center">
                    Tilawah Puspen
                </a>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <a href="{{ route('pemarkahan.show', [$event, 'hafazan-negeri']) }}"
                    class="glass inline-flex justify-center items-center px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition text-center">
                    Hafazan Negeri
                </a>
                <a href="{{ route('pemarkahan.show', [$event, 'hafazan-puspen']) }}"
                    class="glass inline-flex justify-center items-center px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition text-center">
                    Hafazan Puspen
                </a>
            </div>
            <div class="flex justify-center w-full">
                <a href="{{ route('pemarkahan.show', [$event, 'lagu-ketuhanan']) }}"
                class="glass inline-flex justify-center items-center w-full sm:max-w-md px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition"> Lagu Ketuhanan
                </a>
            </div>
            <!-- <div>
                <a href="{{ route('pemarkahan.show', [$event, 'lagu-ketuhanan']) }}"
                    class="glass inline-flex justify-center items-center w-full sm:max-w-md px-4 py-4 rounded-xl font-semibold text-indigo-800 hover:-translate-y-0.5 hover:shadow-xl transition">
                    Lagu Ketuhanan
                </a>
            </div> -->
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
