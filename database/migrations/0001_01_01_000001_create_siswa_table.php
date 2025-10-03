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
        Schema::create('siswa', function (Blueprint $table) {
            $table->id('id_siswa');
            $table->string('nama', '100');
            $table->enum('kelas', ['XI SIJA 1', 'XI SIJA 2', 'XI TJAT 1', 'XI TJAT 2', 'XI TJAT 3', 'XI TJAT 4', 'XI TJAT 5']);
            $table->string('nis')->unique();
            $table->string('password');
            $table->unsignedBigInteger('id_role')->default('3');
            $table->foreign('id_role')->references('id_role')->on('role')->onUpdate('cascade');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user');
        Schema::dropIfExists('siswa');
    }
};
