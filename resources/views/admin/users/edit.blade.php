<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sunting pengguna | Pentadbir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell flex h-16 items-center justify-between">
            <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
            <!-- <a href="{{ route('admin.users.index', array_filter(['tab' => request('tab')])) }}" class="text-sm font-semibold text-indigo-600 hover:text-indigo-800">&larr; Kembali ke senarai</a> -->
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="app-nav-link">Log keluar</button>
            </form>
        </div>
    </nav>

    <main class="app-main app-shell">
        <div class="mx-auto w-full max-w-2xl">
        <h1 class="app-page-title">Sunting pengguna</h1>
        <p class="app-page-desc">{{ $user->name }}</p>

        <form method="POST" action="{{ route('admin.users.update', array_merge(['user' => $user], array_filter(['tab' => request('tab')]))) }}" class="glass-strong mt-8 space-y-5 rounded-2xl p-6">
            @csrf
            @method('PATCH')

            <div>
                <label for="name" class="block text-sm font-medium text-gray-700">Nama Penuh</label>
                <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required
                    class="glass-input mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('name') border-red-500 @enderror">
                @error('name')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div>
                <label for="ic_number" class="block text-sm font-medium text-gray-700">No. IC (12 digit)</label>
                <input id="ic_number" type="text" name="ic_number" value="{{ old('ic_number', $user->ic_number) }}" required maxlength="12" inputmode="numeric" pattern="\d{12}"
                    class="glass-input mt-1 block w-full rounded-lg border border-gray-300 px-3 py-2.5 text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('ic_number') border-red-500 @enderror">
                @error('ic_number')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="border-t border-gray-200 pt-4">
                <label for="password" class="block text-sm font-medium text-gray-700">Kata Laluan Baharu (Jika Perlu Sahaja)</label>
                <p class="mt-1 text-xs text-gray-500">Kosongkan jika tidak menukar kata laluan</p>
                <input id="password" type="text" name="password" value="{{ old('password') }}" autocomplete="off"
                    class="glass-input mt-2 block w-full rounded-lg border border-gray-300 px-3 py-2.5 font-mono text-sm focus:border-indigo-500 focus:ring-indigo-500 @error('password') border-red-500 @enderror"
                    placeholder="Tinggalkan kosong untuk mengekalkan kata laluan sedia ada">
                @error('password')
                    <p class="mt-1 text-xs text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <div class="flex gap-3 pt-2">
                <a href="{{ route('admin.users.index', array_filter(['tab' => request('tab')])) }}"
                    class="inline-flex flex-1 items-center justify-center rounded-lg border border-gray-300 px-4 py-2.5 text-sm font-semibold text-gray-700 hover:bg-gray-50">Batal</a>
                <button type="submit"
                    class="inline-flex flex-1 items-center justify-center rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow hover:bg-indigo-700">Simpan</button>
            </div>
        </form>
        </div>
    </main>
</body>
</html>
