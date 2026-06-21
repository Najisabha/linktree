<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\View\View;

class AdminBannedUserController extends Controller
{
    public function index(): View
    {
        $users = User::query()
            ->where('status', false)
            ->where('role', '!=', 'admin')
            ->latest()
            ->paginate(15);

        return view('admin.banned-users.index', compact('users'));
    }
}
