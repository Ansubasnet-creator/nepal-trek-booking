<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class UserController extends Controller
{
    /**
     * Show all users, 10 on each page.
     */
    public function index(): View
    {
        return view('admin.users', [
            'users' => User::orderBy('name')->paginate(10),
        ]);
    }

    /**
     * Change the role of one user.
     */
    public function update(Request $request, User $user): RedirectResponse
    {
        // Admins can't change their own role, so the site always keeps an admin
        abort_if($user->is($request->user()), 403);

        $data = $request->validate([
            'role' => ['required', Rule::in(User::ROLES)],
        ]);

        $user->update($data);

        return back()->with('status', "{$user->name} is now: {$user->role}.");
    }
}
