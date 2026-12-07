<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ganti kolom teks "category" menjadi relasi "category_id" ke tabel categories.
     */
    public function up(): void
    {
        Schema::table('products', function (Blueprint $table) {
            // foreign key: products.category_id → categories.id
            $table->foreignId('category_id')->nullable()->constrained();
            $table->dropColumn('category');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('products', function (Blueprint $table) {
            $table->dropConstrainedForeignId('category_id');
            $table->string('category', 100)->nullable();
        });
    }
};
