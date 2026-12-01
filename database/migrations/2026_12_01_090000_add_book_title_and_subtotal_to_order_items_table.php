<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            if (!Schema::hasColumn('order_items', 'book_title')) {
                $table->string('book_title')->nullable()->after('book_id');
            }
            if (!Schema::hasColumn('order_items', 'subtotal')) {
                $table->decimal('subtotal', 12, 2)->default(0)->after('quantity');
            }
        });
    }

    public function down(): void
    {
        Schema::table('order_items', function (Blueprint $table) {
            $drops = [];
            if (Schema::hasColumn('order_items', 'book_title')) {
                $drops[] = 'book_title';
            }
            if (Schema::hasColumn('order_items', 'subtotal')) {
                $drops[] = 'subtotal';
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
