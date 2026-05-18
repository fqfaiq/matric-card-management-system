<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\ResetPasswordRequest;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class PasswordResetController extends Controller
{
    public function create(): View
    {
        return view('auth.reset-password');
    }

    public function store(ResetPasswordRequest $request): RedirectResponse
    {
        $user = User::query()
            ->where('email', $request->validated('email'))
            ->firstOrFail();

        $user->password = $request->validated('password');
        $user->save();

        return redirect()
            ->route('login')
            ->with('status', 'Password updated successfully! You can now log in.');
    }
}
