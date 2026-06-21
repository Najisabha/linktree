<?php

namespace App\Http\Controllers;

use App\Models\UserComment;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class UserCommentController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $request->validate([
            'comment' => ['required', 'string', 'max:2000'],
        ]);

        UserComment::create([
            'user_id' => $request->user()->id,
            'comment' => $request->input('comment'),
            'is_from_admin' => false,
        ]);

        return back()->with('status', __('Your comment has been submitted.'));
    }
}
