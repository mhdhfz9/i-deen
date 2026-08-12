<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pentadbir | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <!-- <a href="{{ route('admin.dashboard') }}" class="text-xl font-bold text-indigo-600">Pentadbir</a> -->
                <!-- <a href="{{ route('events.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Ke sistem</a> -->
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="app-nav-link">Log keluar</button>
            </form>
        </div>
    </nav>

    <main class="app-main app-shell">
        <h1 class="text-3xl font-extrabold tracking-tight text-gray-900">Laman Pentadbir</h1>
        <!-- <p class="mt-2 text-gray-600">Urus pengguna, sahkan akaun baharu, dan tetapkan peranan</p> -->

        <div class="mt-10 grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            <a href="{{ route('admin.users.index', ['tab' => 'pending']) }}"
                class="glass rounded-2xl p-6 transition hover:-translate-y-0.5 hover:shadow-xl">
                <p class="text-sm font-medium text-amber-800">Pengguna baharu</p>
                <p class="mt-2 text-4xl font-extrabold text-amber-600">{{ $pendingCount }}</p>
                <p class="mt-2 text-sm text-gray-600">Menunggu pengesahan</p>
            </a>
            <a href="{{ route('admin.users.index') }}"
                class="glass rounded-2xl p-6 transition hover:-translate-y-0.5 hover:shadow-xl">
                <p class="text-sm font-medium text-indigo-800">Semua pengguna</p>
                <p class="mt-2 text-4xl font-extrabold text-indigo-600">{{ $userCount }}</p>
                <p class="mt-2 text-sm text-gray-600">Urus peranan &amp; akses</p>
            </a>
        </div>

        <!-- <div class="mt-10">
            <a href="{{ route('admin.users.index') }}"
                class="inline-flex items-center rounded-lg bg-indigo-600 px-5 py-2.5 font-semibold text-white shadow-md hover:bg-indigo-700">
                Urus pengguna
            </a>
        </div> -->
    </main>
</body>
</html>
