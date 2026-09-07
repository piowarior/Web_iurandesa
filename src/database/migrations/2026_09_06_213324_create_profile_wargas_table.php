<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('profile_wargas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('warga_id')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('nik', 100);
            $table->string('nama', 255);
            $table->string('rt', 30);
            $table->string('rw', 30);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profile_wargas');
    }
};
