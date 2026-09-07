<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('jenis_iuran', function (Blueprint $table) {
            $table->id();
            $table->foreignId('create_by')
                ->nullable()
                ->constrained('users')
                ->nullOnDelete();
            $table->string('name', 255);
            $table->string('nominal', 100);
            $table->date('priode');
            $table->enum('status',['aktif','tidak aktif'])->default('tidak aktif');
            $table->timestamps();
        });
    }


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('jenis_iurans');
    }
};
