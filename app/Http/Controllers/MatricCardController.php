<?php

namespace App\Http\Controllers;

use App\Models\Application;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MatricCardController extends Controller
{
    public function show(): View|RedirectResponse
    {
        $application = Application::query()
            ->where('Matric', auth()->user()->matric)
            ->first();

        if ($application === null) {
            return redirect()
                ->route('application.create')
                ->with('status', 'Please complete the application form first.');
        }

        return view('matric-card.show', [
            'application' => $application,
        ]);
    }
}
