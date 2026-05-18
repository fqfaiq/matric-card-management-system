<?php

namespace App\Http\Controllers;

use App\Support\StudentPhotoStorage;
use Illuminate\Http\Response;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class StudentPhotoController extends Controller
{
    public function show(string $filename): BinaryFileResponse|Response
    {
        $path = StudentPhotoStorage::resolvePath($filename);

        if ($path === null) {
            abort(404);
        }

        return response()->file($path);
    }
}
