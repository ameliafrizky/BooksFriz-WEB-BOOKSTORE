<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $table->string('image')->nullable()->change();

            if (!Schema::hasColumn('banners', 'subtitle')) {
                $table->text('subtitle')->nullable()->after('title');
            }
            if (!Schema::hasColumn('banners', 'badge_text')) {
                $table->string('badge_text')->nullable()->after('subtitle');
            }
            if (!Schema::hasColumn('banners', 'btn1_label')) {
                $table->string('btn1_label')->nullable()->after('badge_text');
            }
            if (!Schema::hasColumn('banners', 'btn1_url')) {
                $table->string('btn1_url')->nullable()->after('btn1_label');
            }
            if (!Schema::hasColumn('banners', 'btn2_label')) {
                $table->string('btn2_label')->nullable()->after('btn1_url');
            }
            if (!Schema::hasColumn('banners', 'btn2_url')) {
                $table->string('btn2_url')->nullable()->after('btn2_label');
            }
            if (!Schema::hasColumn('banners', 'bg_class')) {
                $table->string('bg_class')->nullable()->after('btn2_url');
            }
            if (!Schema::hasColumn('banners', 'image_2')) {
                $table->string('image_2')->nullable()->after('image');
            }
            if (!Schema::hasColumn('banners', 'image_3')) {
                $table->string('image_3')->nullable()->after('image_2');
            }
        });
    }

    public function down(): void
    {
        Schema::table('banners', function (Blueprint $table) {
            $cols = ['subtitle', 'badge_text', 'btn1_label', 'btn1_url', 'btn2_label', 'btn2_url', 'bg_class', 'image_2', 'image_3'];
            $drops = array_values(array_filter($cols, fn ($col) => Schema::hasColumn('banners', $col)));
            if (!empty($drops)) {
                $table->dropColumn($drops);
            }
        });
    }
};
