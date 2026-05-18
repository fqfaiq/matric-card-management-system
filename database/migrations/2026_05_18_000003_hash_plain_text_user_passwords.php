<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration
{
    public function up(): void
    {
        $users = DB::table('users')->select('id', 'password')->get();

        foreach ($users as $user) {
            $password = (string) $user->password;

            if ($password === '') {
                continue;
            }

            if (preg_match('/^\$2[aby]\$/', $password) === 1) {
                continue;
            }

            if (str_starts_with($password, '$argon2')) {
                continue;
            }

            DB::table('users')->where('id', $user->id)->update([
                'password' => Hash::make($password),
                'updated_at' => now(),
            ]);
        }
    }

    public function down(): void
    {
        // Cannot restore plain-text passwords.
    }
};
