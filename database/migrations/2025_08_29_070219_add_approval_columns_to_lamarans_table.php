<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddApprovalColumnsToLamaransTable extends Migration
{
    public function up()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->text('ket_approval')->nullable()->after('tgl_interview');
            $table->date('tgl_checkin')->nullable()->after('ket_approval');
        });
    }

    public function down()
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn(['ket_approval', 'tgl_checkin']);
        });
    }
}