<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up()
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('pelamar','admin_hrga','admin_she','admin_maintenance','admin_produksi') NOT NULL DEFAULT 'pelamar'");
    }

    public function down()
    {
        DB::statement("ALTER TABLE users MODIFY role ENUM('pelamar','admin_hrga','admin_she','admin_maintenance') NOT NULL DEFAULT 'pelamar'");
    }
};
