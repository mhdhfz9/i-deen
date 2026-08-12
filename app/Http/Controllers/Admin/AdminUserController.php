<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\UpdateUserRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\View\View;

class AdminUserController extends Controller
{
    public function index(Request $request): View
    {
        $tab = $request->query('tab', 'all');
        if (! in_array($tab, ['all', 'pending'], true)) {
            $tab = 'all';
        }

        $query = User::query()->orderByDesc('created_at');

        if ($tab === 'pending') {
            $query->whereNull('approved_at');
        } else {
            $query->whereNotNull('approved_at');
        }

        return view('admin.users.index', [
            'users' => $query->paginate(15)->withQueryString(),
            'tab' => $tab,
        ]);
    }

    public function edit(User $user): View
    {
        abort_unless($user->isApproved(), 404);

        return view('admin.users.edit', compact('user'));
    }

    public function update(UpdateUserRequest $request, User $user): RedirectResponse
    {
        abort_unless($user->isApproved(), 403);

        $validated = $request->validated();

        $data = [
            'name' => $validated['name'],
            'ic_number' => $validated['ic_number'],
        ];

        if (! empty($validated['password'])) {
            $data['password'] = Hash::make($validated['password']);
        }

        $user->update($data);

        return redirect()
            ->route('admin.users.index', ['tab' => $request->query('tab', 'all')])
            ->with('status', 'Maklumat pengguna telah dikemas kini.');
    }

    public function updateRole(Request $request, User $user): RedirectResponse
    {
        abort_unless($user->isApproved(), 403);

        $validated = $request->validate([
            'is_admin' => ['required', 'boolean'],
        ]);

        if ($user->is_admin && ! $validated['is_admin']) {
            $otherAdmins = User::query()
                ->where('is_admin', true)
                ->where('id', '!=', $user->id)
                ->count();
            if ($otherAdmins === 0) {
                return back()->withErrors(['is_admin' => 'Sekurang-kurangnya seorang pentadbir diperlukan.']);
            }
        }

        $user->update(['is_admin' => $validated['is_admin']]);

        $tab = in_array($request->input('tab'), ['all', 'pending'], true) ? $request->input('tab') : 'all';

        return redirect()
            ->route('admin.users.index', ['tab' => $tab])
            ->with('status', 'Peranan pengguna dikemas kini.');
    }

    public function approve(User $user): RedirectResponse
    {
        if ($user->isApproved()) {
            return redirect()
                ->route('admin.users.index', ['tab' => 'pending'])
                ->with('status', 'Akaun ini sudah disahkan.');
        }

        $user->forceFill(['approved_at' => now()])->save();

        return redirect()
            ->route('admin.users.index', ['tab' => 'pending'])
            ->with('status', 'Akaun '.$user->name.' telah disahkan.');
    }

    public function destroy(Request $request, User $user): RedirectResponse
    {
        if ($user->is($request->user())) {
            return back()->withErrors(['user' => 'Anda tidak boleh memadam akaun sendiri.']);
        }

        if ($user->isApproved() && $user->is_admin) {
            $otherAdmins = User::query()
                ->where('is_admin', true)
                ->where('id', '!=', $user->id)
                ->count();
            if ($otherAdmins === 0) {
                return back()->withErrors(['user' => 'Tidak boleh memadam pentadbir terakhir.']);
            }
        }

        $name = $user->name;
        $wasPending = ! $user->isApproved();
        $user->delete();

        $nextTab = $wasPending
            ? 'pending'
            : (in_array($request->input('tab'), ['all', 'pending'], true) ? $request->input('tab') : 'all');

        return redirect()
            ->route('admin.users.index', ['tab' => $nextTab])
            ->with('status', $wasPending
                ? 'Permohonan "'.$name.'" telah dibatalkan.'
                : 'Pengguna "'.$name.'" telah dipadam.');
    }
}
