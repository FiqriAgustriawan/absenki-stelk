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
        Schema::create('absensis', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->string('nama_guru')->nullable();
            $table->string('jurusan');
            $table->string('kelas');
            $table->string('kode_kelas')->nullable();
            $table->string('tingkat')->nullable();
            $table->string('tingkat_romawi')->nullable();
            $table->date('tanggal');
            $table->string('jam_mengajar');
            $table->text('alasan');
            $table->timestamps();

            $table->foreign('user_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('absensis');
    }
};