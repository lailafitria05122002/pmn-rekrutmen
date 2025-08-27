<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->enum('status_verifikasi', ['belum', 'diterima', 'ditolak'])->default('belum')->after('status');
        });
    }

    public function down()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn(['status_verifikasi', 'catatan_admin']);
        });
    }
};