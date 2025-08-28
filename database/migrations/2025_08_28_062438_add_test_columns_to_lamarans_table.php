
<?php
// Migration: add_test_columns_to_lamarans_table.php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->decimal('nilai_teslapangan', 5, 2)->nullable()->after('catatan_admin');
            $table->text('ket_lapangan')->nullable()->after('nilai_teslapangan');
  
            $table->decimal('nilai_tespengalaman', 5, 2)->nullable()->after('ket_lapangan');
            $table->text('ket_pengalaman')->nullable()->after('nilai_tespengalaman');

            $table->index('nilai_teslapangan');
            $table->index('nilai_tespengalaman');
        });
    }

    public function down(): void
    {
        Schema::table('lamarans', function (Blueprint $table) {
            $table->dropColumn([
                'nilai_teslapangan', 
                'ket_lapangan',
                'nilai_tespengalaman', 
                'ket_pengalaman'
            ]);
        });
    }
};