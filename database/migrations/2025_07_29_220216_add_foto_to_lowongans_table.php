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
    Schema::table('lowongans', function (Blueprint $table) {
        $table->string('foto')->nullable()->after('is_aktif');
    });
}

public function down()
{
    Schema::table('lowongans', function (Blueprint $table) {
        $table->dropColumn('foto');
    });
}
};