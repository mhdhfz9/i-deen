<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AdminDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('admin.dashboard', [
            'pendingCount' => User::query()->whereNull('approved_at')->count(),
            'userCount' => User::query()->whereNotNull('approved_at')->count(),
        ]);
    }
}
