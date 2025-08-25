<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::create('lowongans', function (Blueprint $table) {
            $table->id();
            $table->string('judul'); // Nama posisi, misalnya: Staff HR
            $table->string('slug')->unique(); // Untuk URL detail lowongan
            $table->text('deskripsi')->nullable(); // Penjelasan posisi
            $table->string('departemen')->nullable(); // HRGA, SHE, Maintenance, dll
            $table->date('batas_akhir')->nullable(); // Tanggal akhir pendaftaran
            $table->boolean('is_aktif')->default(true); // Untuk menonaktifkan lowongan
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('lowongans');
    }
};
