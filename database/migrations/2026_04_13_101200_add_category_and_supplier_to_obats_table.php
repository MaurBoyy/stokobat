<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->foreignId('category_id')->nullable()->constrained('categories')->nullOnDelete()->after('kode');
            $table->foreignId('supplier_id')->nullable()->constrained('suppliers')->nullOnDelete()->after('category_id');
            $table->dropColumn(['harga_beli', 'harga_jual']);
        });
    }

    public function down(): void
    {
        Schema::table('obats', function (Blueprint $table) {
            $table->decimal('harga_beli', 15, 2)->default(0)->after('stok');
            $table->decimal('harga_jual', 15, 2)->default(0)->after('harga_beli');
            $table->dropConstrainedForeignId('category_id');
            $table->dropConstrainedForeignId('supplier_id');
        });
    }
};
