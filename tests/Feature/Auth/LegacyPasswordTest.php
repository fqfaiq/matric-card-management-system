<?php

use App\Models\User;
use App\Support\LegacyPassword;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('legacy plain text password can log in and is rehashed to bcrypt', function () {
    $user = User::factory()->create([
        'email' => '99ab99999@undergrad.uis.edu.my',
    ]);

    \Illuminate\Support\Facades\DB::table('users')
        ->where('id', $user->id)
        ->update(['password' => 'plain-secret']);

    $user->refresh();

    expect(LegacyPassword::check($user, 'plain-secret'))->toBeTrue();

    $this->post(route('login'), [
        'email' => '99ab99999@undergrad.uis.edu.my',
        'password' => 'plain-secret',
    ])->assertRedirect(route('dashboard'));

    $user->refresh();

    expect(LegacyPassword::isBcryptHash($user->password))->toBeTrue();
    expect(Hash::check('plain-secret', $user->password))->toBeTrue();
});

test('bcrypt passwords still work', function () {
    $user = User::factory()->create([
        'email' => '88ab88888@undergrad.uis.edu.my',
        'password' => 'password123',
    ]);

    $this->post(route('login'), [
        'email' => '88ab88888@undergrad.uis.edu.my',
        'password' => 'password123',
    ])->assertRedirect(route('dashboard'));
});
