<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->decimal('nilai_akhir', 5, 2)->nullable()->after('ket_pengalaman');
            $table->date('tgl_interview')->nullable()->after('nilai_akhir');
            $table->text('ket_interview')->nullable()->after('tgl_interview');
        });
    }

    public function down()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn(['nilai_akhir', 'tgl_interview', 'ket_interview']);
        });
    }
};