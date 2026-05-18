<?php

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('users can register with matric number', function () {
    $response = $this->post('/register', [
        'name' => 'Ahmad Bin Ali',
        'matric' => '9999999',
        'email' => '99ab99999@undergrad.uis.edu.my',
        'password' => 'password123',
        'password_confirmation' => 'password123',
    ]);

    $response->assertRedirect(route('login'));

    expect(User::query()->where('email', '99ab99999@undergrad.uis.edu.my')->exists())->toBeTrue();
});
