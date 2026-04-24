<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->foreignId('satuan_id')->nullable()->constrained('satuans')->nullOnDelete()->after('supplier_id');
            $table->foreignId('lokasi_rak_id')->nullable()->constrained('lokasi_raks')->nullOnDelete()->after('satuan_id');
        });

        Schema::table('obats', function (Blueprint $table) {
            $table->dropColumn(['satuan', 'lokasi_rak']);
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->string('satuan')->default('strip')->after('supplier_id');
            $table->string('lokasi_rak')->nullable()->after('tanggal_kadaluarsa');
            $table->dropConstrainedForeignId('satuan_id');
            $table->dropConstrainedForeignId('lokasi_rak_id');
        });
    }
};
