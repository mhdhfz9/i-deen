<!DOCTYPE html>
<html lang="ms">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengguna | Pentadbir</title>
    <script src="https://cdn.tailwindcss.com"></script>
    @include('partials.theme')
</head>
<body class="app-body min-h-screen">
    <nav class="glass-nav sticky top-0 z-40">
        <div class="app-shell flex h-16 items-center justify-between">
            <div class="flex items-center gap-6">
                <a href="{{ route('events.index') }}" class="app-brand">i-Deen</a>
                <!-- <a href="{{ route('admin.dashboard') }}" class="text-sm text-slate-600 hover:text-slate-900">Papan pemuka</a> -->
            </div>
            <form method="POST" action="{{ route('logout') }}" class="shrink-0">
                @csrf
                <button type="submit" class="app-nav-link">Log keluar</button>
            </form>
        </div>
    </nav>

    <main class="app-main app-shell">
        @if (session('status'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-900">{{ session('status') }}</div>
        @endif
        @if ($errors->has('user'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first('user') }}</div>
        @endif
        @if ($errors->has('is_admin'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">{{ $errors->first('is_admin') }}</div>
        @endif

        <!-- <h1 class="text-3xl font-extrabold text-gray-900">Urus Pengguna</h1> -->

        <!-- <div class="mt-6 flex flex-wrap gap-2">
            <a href="{{ route('admin.users.index', ['tab' => 'all']) }}"
                class="rounded-lg px-4 py-2 text-sm font-semibold {{ ($tab ?? 'all') === 'all' ? 'bg-indigo-600 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' }}">
                Semua pengguna
            </a>
            <a href="{{ route('admin.users.index', ['tab' => 'pending']) }}"
                class="rounded-lg px-4 py-2 text-sm font-semibold {{ ($tab ?? 'all') === 'pending' ? 'bg-amber-600 text-white' : 'bg-white text-gray-700 ring-1 ring-gray-200 hover:bg-gray-50' }}">
                Pengguna baharu
            </a>
        </div> -->

        <h1 class="text-3xl font-extrabold text-gray-900">
            @if (($tab ?? 'all') === 'pending')
                Permohonan Pengguna Baharu
            @else
                Pengurusan Pengguna
            @endif
        </h1>

        <div class="glass mt-8 overflow-hidden rounded-2xl">
            @if (($tab ?? 'all') === 'pending')
                <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50/80">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-gray-700">Nama</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">No. IC</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white/60">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $user->ic_number ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <form method="POST" action="{{ route('admin.users.approve', $user) }}" class="inline">
                                            @csrf
                                            <button type="submit" class="rounded-lg bg-emerald-600 px-3 py-1.5 text-xs font-semibold text-white hover:bg-emerald-700">Sahkan akaun</button>
                                        </form>
                                        @if (! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                                onsubmit="return confirm('Batalkan permohonan ini dan padam rekod?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="rounded-lg border border-amber-300 bg-amber-50 px-3 py-1.5 text-xs font-semibold text-amber-900 hover:bg-amber-100">Batalkan akaun</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="3" class="px-4 py-12 text-center text-gray-500">Tiada pengguna baharu menunggu pengesahan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @else
                <table class="min-w-full divide-y divide-gray-200 text-left text-sm">
                    <thead class="bg-gray-50/80">
                        <tr>
                            <th class="px-4 py-3 font-semibold text-gray-700">Nama</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">No. IC</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Status</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Peranan</th>
                            <th class="px-4 py-3 font-semibold text-gray-700">Tindakan</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 bg-white/60">
                        @forelse ($users as $user)
                            <tr>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $user->name }}</td>
                                <td class="px-4 py-3 text-gray-600">{{ $user->ic_number ?? '—' }}</td>
                                <td class="px-4 py-3">
                                    <span class="rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-semibold text-emerald-800">Disahkan</span>
                                </td>
                                <td class="px-4 py-3">
                                    <form method="POST" action="{{ route('admin.users.role', $user) }}" class="flex flex-wrap items-center gap-2">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="tab" value="all">
                                        <select name="is_admin" class="rounded-lg border border-gray-300 py-1.5 pl-2 pr-8 text-sm focus:border-indigo-500 focus:ring-indigo-500">
                                            <option value="0" @selected(! $user->is_admin)>Pengguna</option>
                                            <option value="1" @selected($user->is_admin)>Pentadbir</option>
                                        </select>
                                        <button type="submit" class="rounded-lg bg-slate-800 px-3 py-1.5 text-xs font-semibold text-white hover:bg-slate-900">Simpan</button>
                                    </form>
                                </td>
                                <td class="px-4 py-3">
                                    <div class="flex flex-wrap items-center gap-2">
                                        <a href="{{ route('admin.users.edit', ['user' => $user, 'tab' => 'all']) }}"
                                            class="rounded-lg border border-indigo-200 bg-white px-3 py-1.5 text-xs font-semibold text-indigo-700 hover:bg-indigo-50">Edit</a>
                                        @if (! $user->is(auth()->user()))
                                            <form method="POST" action="{{ route('admin.users.destroy', $user) }}" class="inline"
                                                onsubmit="return confirm('Padam pengguna ini? Tindakan tidak boleh diundur.');">
                                                @csrf
                                                @method('DELETE')
                                                <input type="hidden" name="tab" value="all">
                                                <button type="submit" class="rounded-lg border border-red-200 bg-white px-3 py-1.5 text-xs font-semibold text-red-600 hover:bg-red-50">Padam</button>
                                            </form>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="px-4 py-12 text-center text-gray-500">Tiada pengguna yang telah disahkan.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            @endif
        </div>

        @if ($users->hasPages())
            <div class="mt-8">{{ $users->links('vendor.pagination.glass') }}</div>
        @endif
    </main>
</body>
</html>
