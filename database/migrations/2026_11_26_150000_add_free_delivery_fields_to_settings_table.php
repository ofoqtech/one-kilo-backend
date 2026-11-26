<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->boolean('free_delivery_enabled')->default(false)->after('promotion_url');
            $table->json('free_delivery_days')->nullable()->after('free_delivery_enabled');
        });
    }

    public function down(): void
    {
        Schema::table('settings', function (Blueprint $table) {
            $table->dropColumn(['free_delivery_enabled', 'free_delivery_days']);
        });
    }
};
