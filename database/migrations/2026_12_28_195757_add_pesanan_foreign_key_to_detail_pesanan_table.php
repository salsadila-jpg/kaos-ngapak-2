<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('detail_pesanan', 'id_pesanan')) {
            return;
        }

        $foreignKeys = Schema::getForeignKeys('detail_pesanan');

        $alreadyExists = collect($foreignKeys)->contains(function ($key) {
            return in_array('id_pesanan', $key['columns'], true)
                && $key['foreign_table'] === 'pesanan'
                && in_array('id', $key['foreign_columns'], true);
        });

        if (!$alreadyExists) {
            Schema::table('detail_pesanan', function (Blueprint $table) {
                $table->foreign('id_pesanan')
                    ->references('id')
                    ->on('pesanan')
                    ->cascadeOnDelete();
            });
        }
    }

    public function down(): void
    {
        $foreignKeys = Schema::getForeignKeys('detail_pesanan');

        foreach ($foreignKeys as $key) {
            if (
                in_array('id_pesanan', $key['columns'], true)
                && $key['foreign_table'] === 'pesanan'
            ) {
                Schema::table('detail_pesanan', function (Blueprint $table) use ($key) {
                    $table->dropForeign($key['name']);
                });
            }
        }
    }
};
