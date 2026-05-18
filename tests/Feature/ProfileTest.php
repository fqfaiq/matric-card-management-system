<?php

use App\Models\Application;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('profile shows application details for authenticated user', function () {
    $user = User::factory()->create(['matric' => '2339010']);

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
        ->get(route('profile'))
        ->assertOk()
        ->assertSee('User Profile')
        ->assertSee($user->email)
        ->assertSee('Diploma Computer Science - MS39');
});

test('profile redirects to application form when no application exists', function () {
    $user = User::factory()->create(['matric' => '1111111']);

    $this->actingAs($user)
        ->get(route('profile'))
        ->assertRedirect(route('application.create'));
});
