<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasTable('applyform')) {
            return;
        }

        Schema::create('applyform', function (Blueprint $table) {
            $table->string('NAME', 200)->nullable();
            $table->string('Matric', 50)->nullable()->index();
            $table->string('Faculty', 200)->nullable();
            $table->string('Programme', 200)->nullable();
            $table->string('PhoneNo', 50)->nullable();
            $table->string('Session', 200)->nullable();
            $table->string('Photo', 255)->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('applyform');
    }
};
