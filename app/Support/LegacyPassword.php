<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Hash;

class LegacyPassword
{
    public static function check(User $user, string $plain): bool
    {
        $stored = $user->getAuthPassword();

        if ($stored === null || $stored === '') {
            return false;
        }

        if (self::isBcryptHash($stored)) {
            return Hash::check($plain, $stored);
        }

        if (self::isArgonHash($stored)) {
            return password_verify($plain, $stored);
        }

        return hash_equals($stored, $plain);
    }

    public static function rehashIfNeeded(User $user, string $plain): void
    {
        $stored = $user->getAuthPassword();

        if ($stored !== null && self::isBcryptHash($stored) && ! Hash::needsRehash($stored)) {
            return;
        }

        if ($stored !== null && self::isArgonHash($stored)) {
            return;
        }

        $user->forceFill([
            'password' => $plain,
        ])->save();
    }

    public static function isBcryptHash(string $hash): bool
    {
        return preg_match('/^\$2[aby]\$/', $hash) === 1;
    }

    public static function isArgonHash(string $hash): bool
    {
        return str_starts_with($hash, '$argon2');
    }
}
