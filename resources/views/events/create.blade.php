<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tambah Program | {{ config('app.name') }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">

    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell">
            <div class="flex justify-between h-16 items-center gap-4">
                <a href="{{ route('events.index') }}" class="text-sm font-medium text-indigo-600 hover:text-indigo-800 shrink-0">&larr; Senarai program</a>
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                    @csrf
                    <button class="app-nav-link">Log keluar</button>
                </form>
            </div>
        </div>
    </nav>

    <main class="app-main app-shell">
        <header class="mb-8">
            <h1 class="app-page-title">Tambah Program</h1>
            <p class="mt-1 text-gray-600">Masukkan nama dan tarikh program baru.</p>
        </header>

        <div class="glass-strong max-w-lg rounded-2xl p-6 sm:p-8">
            <form method="POST" action="{{ route('events.store') }}" class="space-y-5">
                @csrf

                <div>
                    <label for="name" class="block text-sm font-semibold text-gray-700">Nama Program</label>
                    <input id="name" name="name" type="text" value="{{ old('name') }}" required autofocus
                        class="glass-input mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    @error('name')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div>
                    <label for="event_date" class="block text-sm font-semibold text-gray-700">Tarikh Program</label>
                    <input id="event_date" name="event_date" type="date" value="{{ old('event_date') }}" required
                        class="glass-input mt-1 block w-full rounded-lg border border-gray-300 p-3 shadow-sm focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500">
                    @error('event_date')<p class="mt-1 text-xs text-red-600">{{ $message }}</p>@enderror
                </div>

                <div class="flex flex-wrap items-center gap-3 pt-2">
                    <button type="submit"
                        class="inline-flex items-center justify-center rounded-xl bg-indigo-600 px-5 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700 transition">
                        Simpan Program
                    </button>
                    <a href="{{ route('events.index') }}" class="text-sm text-gray-600 hover:text-gray-900">
                        Batal
                    </a>
                </div>
            </form>
        </div>
    </main>

</body>
</html>
