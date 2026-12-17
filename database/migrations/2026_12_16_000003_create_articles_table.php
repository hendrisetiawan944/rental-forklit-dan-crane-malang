<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void { Schema::create('articles', function(Blueprint $table){ $table->id(); $table->string('title'); $table->string('slug')->unique(); $table->text('excerpt')->nullable(); $table->longText('content'); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete(); $table->string('seo_title')->nullable(); $table->string('meta_description', 300)->nullable(); $table->string('image')->nullable(); $table->enum('status',['draft','published'])->default('draft'); $table->timestamp('published_at')->nullable(); $table->timestamps(); }); }
 public function down(): void { Schema::dropIfExists('articles'); }
};
