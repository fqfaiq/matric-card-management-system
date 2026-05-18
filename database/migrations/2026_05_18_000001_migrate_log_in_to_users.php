<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('log_in')) {
            return;
        }

        $rows = DB::table('log_in')->get();

        foreach ($rows as $row) {
            $email = strtolower(trim((string) ($row->EMAIL ?? '')));

            if ($email === '') {
                continue;
            }

            $matric = trim((string) ($row->Matric ?? ''));

            if ($matric === '') {
                continue;
            }

            DB::table('users')->updateOrInsert(
                ['email' => $email],
                [
                    'name' => trim((string) ($row->NAME ?? 'User')) ?: 'User',
                    'matric' => $matric,
                    'password' => $row->PASSWORD,
                    'created_at' => now(),
                    'updated_at' => now(),
                ],
            );
        }
    }

    public function down(): void
    {
        // Data migration is not reversed automatically.
    }
};
