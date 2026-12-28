<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('detail_pesanan', 'product_id')) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->unsignedBigInteger('product_id')
                    ->nullable()
                    ->after('id_pesanan');
            });
        }

        $foreignKeys = Schema::getForeignKeys('detail_pesanan');
        $alreadyExists = collect($foreignKeys)->contains(function ($key) {
            return in_array('product_id', $key['columns'], true)
                && $key['foreign_table'] === 'products'
                && in_array('id', $key['foreign_columns'], true);
        });

        if (!$alreadyExists) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->foreign('product_id')
                    ->references('id')
                    ->on('products')
                    ->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('detail_pesanan', 'product_id')) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->dropForeign(['product_id']);
                $table->dropColumn('product_id');
            });
        }
    }
};
