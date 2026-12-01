<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            // Drop foreign key lama (kalau ada)
            $table->dropForeign(['book_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            // Ubah book_id jadi nullable, tipe harus sama dengan books.id (bigint unsigned)
            $table->unsignedBigInteger('book_id')->nullable()->change();

            // Tambah foreign key baru dengan ON DELETE SET NULL
            $table->foreign('book_id')
                  ->references('id')
                  ->on('books')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $table->dropForeign(['book_id']);
        });

        Schema::table('order_items', function (Blueprint $table) {
            $table->unsignedBigInteger('book_id')->nullable(false)->change();

            $table->foreign('book_id')
                  ->references('id')
                  ->on('books')
                  ->onDelete('restrict');
        });
    }
};