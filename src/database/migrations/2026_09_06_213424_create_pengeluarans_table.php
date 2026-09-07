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
        Schema::create('pengeluarans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('jenis_iuran_id')
                ->nullable()
                ->constrained('jenis_iuran')
                ->nullOnDelete();
            $table->string('deskripsi', 255);
            $table->string('nominal', 255);
            $table->date('tanggal');
            $table->enum('status',['selesai', 'belum selesai']);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pengeluarans');
    }
};
