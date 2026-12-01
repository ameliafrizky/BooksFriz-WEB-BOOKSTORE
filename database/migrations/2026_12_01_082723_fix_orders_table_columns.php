<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (Schema::hasColumn('orders', 'invoice_number') && !Schema::hasColumn('orders', 'order_number')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->renameColumn('invoice_number', 'order_number');
            });
        }

        if (Schema::hasColumn('orders', 'shipping_status') && !Schema::hasColumn('orders', 'order_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->renameColumn('shipping_status', 'order_status');
            });
        }

        Schema::table('orders', function (Blueprint $table) {
            if (!Schema::hasColumn('orders', 'recipient_name')) {
                $table->string('recipient_name')->nullable()->after('user_id');
            }
            if (!Schema::hasColumn('orders', 'recipient_phone')) {
                $table->string('recipient_phone')->nullable()->after('recipient_name');
            }
            if (!Schema::hasColumn('orders', 'notes')) {
                $table->text('notes')->nullable()->after('total_amount');
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $drops = [];
            foreach (['recipient_name', 'recipient_phone', 'notes'] as $col) {
                if (Schema::hasColumn('orders', $col)) {
                    $drops[] = $col;
                }
            }
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });

        if (Schema::hasColumn('orders', 'order_number') && !Schema::hasColumn('orders', 'invoice_number')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->renameColumn('order_number', 'invoice_number');
            });
        }

        if (Schema::hasColumn('orders', 'order_status') && !Schema::hasColumn('orders', 'shipping_status')) {
            Schema::table('orders', function (Blueprint $table) {
                $table->renameColumn('order_status', 'shipping_status');
            });
        }
    }
};
