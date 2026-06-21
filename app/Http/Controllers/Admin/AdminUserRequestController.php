<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\UserRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class AdminUserRequestController extends Controller
{
    public function index(): View
    {
        $requests = UserRequest::query()
            ->with('user')
            ->latest()
            ->paginate(15);

        return view('admin.requests.index', compact('requests'));
    }

    public function update(Request $request, UserRequest $userRequest): RedirectResponse
    {
        $request->validate([
            'status' => ['required', 'in:pending,approved,rejected'],
        ]);

        $userRequest->update(['status' => $request->input('status')]);

        return back()->with('status', __('Request updated successfully.'));
    }
}
