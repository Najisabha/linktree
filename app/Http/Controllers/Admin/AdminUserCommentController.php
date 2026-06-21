<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use App\Models\UserComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserCommentController extends Controller
{
    public function index(): View
    {
        $comments = UserComment::query()
            ->with(['user', 'admin'])
            ->latest()
            ->paginate(15);

        return view('admin.comments.index', compact('comments'));
    }

    public function store(Request $request, User $user): RedirectResponse
    {
        $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        UserComment::create([
            'user_id' => $user->id,
            'admin_id' => $request->user()->id,
            'comment' => $request->input('comment'),
            'is_from_admin' => true,
        ]);

        return back()->with('status', __('Comment added successfully.'));
    }
}
