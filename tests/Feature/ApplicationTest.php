<?php

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\File;

uses(RefreshDatabase::class);

beforeEach(function () {
    $uploads = storage_path('framework/testing/uploads');
    File::ensureDirectoryExists($uploads);
    config(['matric.uploads_path' => $uploads]);
});

test('user with existing application sees already submitted page', function () {
    $user = User::factory()->create(['matric' => '7777777']);

    Application::query()->create([
        'NAME' => $user->name,
        'Matric' => $user->matric,
        'Faculty' => config('matric.faculties.0'),
        'Programme' => 'MS39',
        'PhoneNo' => '0123456789',
        'Session' => config('matric.sessions.0'),
        'Photo' => 'test.jpg',
    ]);

    $this->actingAs($user)
        ->get(route('application.create'))
        ->assertOk()
        ->assertSee('already submitted', false);
});

test('matric card redirects to application when none exists', function () {
    $user = User::factory()->create(['matric' => '6666666']);

    $this->actingAs($user)
        ->get(route('matric-card.show'))
        ->assertRedirect(route('application.create'));
});

test('dashboard is available for authenticated users', function () {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->get(route('dashboard'))
        ->assertOk()
        ->assertSee('WELCOME TO UIS MATRIC CARD MANAGEMENT SYSTEM');
});
