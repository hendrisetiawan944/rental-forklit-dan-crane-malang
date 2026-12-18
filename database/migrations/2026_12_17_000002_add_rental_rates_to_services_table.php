<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->unsignedBigInteger('daily_rate')->nullable();
            $table->unsignedBigInteger('weekly_rate')->nullable();
            $table->unsignedBigInteger('monthly_rate')->nullable();
            $table->unsignedBigInteger('operator_daily_rate')->nullable();
            $table->unsignedBigInteger('delivery_fee')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn(['daily_rate', 'weekly_rate', 'monthly_rate', 'operator_daily_rate', 'delivery_fee']);
        });
    }
};