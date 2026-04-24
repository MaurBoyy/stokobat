<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete()->after('obat_id');
            $table->string('batch_code')->nullable()->after('supplier_id');
        });
    }

    public function down(): void
    {
        Schema::table('mutasi_stoks', function (Blueprint $table) {
            $table->dropConstrainedForeignId('supplier_id');
            $table->dropColumn('batch_code');
        });
    }
};
