<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Method 1: Using raw SQL (recommended for this case)
        DB::statement('ALTER TABLE lamarans MODIFY COLUMN status VARCHAR(50) DEFAULT "menunggu"');
        DB::statement('ALTER TABLE lamarans MODIFY COLUMN status_verifikasi VARCHAR(50) DEFAULT "belum"');
        
        // Alternative Method 2: Drop and recreate columns (more drastic)
        /*
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn(['status', 'status_verifikasi']);
        });
        
        Schema::table('lamarans', function (Blueprint $table) {
            $table->string('status', 50)->default('menunggu')->after('lowongan_id');
            $table->string('status_verifikasi', 50)->default('belum')->after('status');
        });
        */
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Revert back to smaller column sizes if needed
        DB::statement('ALTER TABLE lamarans MODIFY COLUMN status VARCHAR(20) DEFAULT "menunggu"');
        DB::statement('ALTER TABLE lamarans MODIFY COLUMN status_verifikasi VARCHAR(20) DEFAULT "belum"');
    }
};