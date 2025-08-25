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
    Schema::table('lamarans', function (Blueprint $table) {
        $table->text('catatan_admin')->nullable()->after('status');
    });
}

public function down()
{
    Schema::table('lamarans', function (Blueprint $table) {
        $table->dropColumn('catatan_admin');
    });
}
};