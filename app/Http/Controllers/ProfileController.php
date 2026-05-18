<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $user = auth()->user();

        $application = Application::query()
            ->where('Matric', $user->matric)
            ->first();

        if ($application === null) {
            return redirect()
                ->route('application.create')
                ->with('status', 'Please complete the application form first.');
        }

        return view('profile.show', [
            'user' => $user,
            'application' => $application,
        ]);
    }
}
