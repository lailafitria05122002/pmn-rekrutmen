<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->date('tgl_tespengalaman')->nullable()->after('tgl_teslapangan');
            $table->string('berkas_nilai')->nullable()->after('ket_pengalaman');
        });
    }

    public function down()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn(['tgl_tespengalaman', 'berkas_nilai']);
        });
    }
};