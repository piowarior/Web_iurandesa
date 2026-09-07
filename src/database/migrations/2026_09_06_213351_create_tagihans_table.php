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
        Schema::create('tagihans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_iuran_id')
                ->constrained('jenis_iuran')
                ->cascadeOnDelete();
            $table->foreignId('warga_id')
                ->constrained('users')
                ->cascadeOnDelete();
            $table->string('nominal', 100);
            $table->string('bulan', 100);
            $table->string('tahun', 100);
            $table->enum('status',['lunas', 'belum lunas']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tagihans');
    }
};
