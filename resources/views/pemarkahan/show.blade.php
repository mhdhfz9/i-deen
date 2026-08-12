<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $label }} — Pemarkahan | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">

    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <!-- <a href="{{ route('senarai-acara', $event) }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">← Senarai acara</a> -->
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button type="submit" class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        <div class="glass p-8">
            <p class="app-page-meta">{{ $event->name }} · {{ $event->event_date->format('d M Y') }}</p>
            <h1 class="app-page-title mt-2">Pemarkahan</h1>
            <p class="mt-1 text-lg font-semibold tracking-tight text-slate-800">{{ $label }}</p>
            <p class="mt-6 text-sm leading-relaxed text-slate-600">
                Ruang untuk borang atau jadual pemarkahan bagi kategori ini akan ditambah di sini.
            </p>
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
