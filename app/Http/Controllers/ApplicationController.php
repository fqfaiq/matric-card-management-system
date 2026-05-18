<?php

namespace App\Http\Controllers;

use App\Http\Requests\Application\ConfirmApplicationRequest;
use App\Http\Requests\Application\PreviewApplicationRequest;
use App\Models\Application;
use App\Support\StudentPhotoStorage;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ApplicationController extends Controller
{
    public function create(): View|RedirectResponse
    {
        $user = auth()->user();

        if (Application::query()->where('Matric', $user->matric)->exists()) {
            return view('applications.already-submitted');
        }

        return view('applications.create', [
            'user' => $user,
        ]);
    }

    public function preview(PreviewApplicationRequest $request): View
    {
        $user = auth()->user();
        $photoFilename = StudentPhotoStorage::store($request->file('Photo'), $user->matric);

        return view('applications.preview', [
            'user' => $user,
            'faculty' => $request->validated('Faculty'),
            'programme' => $request->validated('Programme'),
            'phone' => $request->validated('PhoneNo'),
            'session' => $request->validated('Session'),
            'photoFilename' => $photoFilename,
        ]);
    }

    public function store(ConfirmApplicationRequest $request): RedirectResponse
    {
        $photoFilename = $request->validated('Photo');

        if (! StudentPhotoStorage::exists($photoFilename)) {
            return redirect()
                ->route('application.create')
                ->withErrors(['Photo' => 'Uploaded photo is missing. Please submit the form again.']);
        }

        if (Application::query()->where('Matric', $request->validated('Matric'))->exists()) {
            return redirect()
                ->route('matric-card.show')
                ->with('status', 'You have already submitted an application.');
        }

        Application::query()->create([
            'NAME' => $request->validated('NAME'),
            'Matric' => $request->validated('Matric'),
            'Faculty' => $request->validated('Faculty'),
            'Programme' => $request->validated('Programme'),
            'PhoneNo' => $request->validated('PhoneNo'),
            'Session' => $request->validated('Session'),
            'Photo' => $photoFilename,
        ]);

        return redirect()
            ->route('matric-card.show')
            ->with('application_success', true);
    }
}
