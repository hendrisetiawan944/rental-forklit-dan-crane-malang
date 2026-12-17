<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        foreach (['news', 'articles', 'services'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->unsignedBigInteger('views')->default(0);
            });
        }
    }

    public function down(): void
    {
        foreach (['news', 'articles', 'services'] as $tableName) {
            Schema::table($tableName, function (Blueprint $table) {
                $table->dropColumn('views');
            });
        }
    }
};
