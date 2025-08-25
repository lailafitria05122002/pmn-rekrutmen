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
    // database/migrations/xxxx_xx_xx_create_pelamars_table.php
public function up()
{
    Schema::create('pelamars', function (Blueprint $table) {
        $table->id();
        $table->string('nama');
        $table->string('email')->unique();
        $table->string('hp');
        $table->string('alamat');
        $table->string('pendidikan');
        $table->string('sosial');
        $table->string('posisi');
        $table->string('cv');
        $table->string('ijazah');
        $table->string('tambahan');
        $table->string('sertif');
        $table->enum('status_verifikasi', ['belum', 'diterima', 'ditolak'])->default('belum');
        $table->timestamps();
    });
}
};