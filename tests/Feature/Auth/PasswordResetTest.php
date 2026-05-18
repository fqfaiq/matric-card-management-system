<?php

use App\Models\User;
use App\Support\LegacyPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('password reset stores a bcrypt hash', function () {
    $user = User::factory()->create([
        'email' => '99ab99999@undergrad.uis.edu.my',
    ]);

    $this->post(route('password.update'), [
        'email' => $user->email,
        'password' => 'new-password-99',
        'password_confirmation' => 'new-password-99',
    ])->assertRedirect(route('login'));

    $user->refresh();

    expect(LegacyPassword::isBcryptHash($user->password))->toBeTrue();
    expect(Hash::check('new-password-99', $user->password))->toBeTrue();
});
