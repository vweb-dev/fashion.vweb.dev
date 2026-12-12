<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up(): void {
 Schema::create('collections',function(Blueprint $t){$t->id();$t->string('name');$t->string('slug')->unique();$t->boolean('active')->default(false);$t->timestamps();});
 Schema::create('products',function(Blueprint $t){$t->id();$t->foreignId('collection_id')->constrained()->restrictOnDelete();$t->string('name');$t->string('slug')->unique();$t->text('description')->nullable();$t->boolean('active')->default(false);$t->timestamps();});
 Schema::create('product_variants',function(Blueprint $t){$t->id();$t->foreignId('product_id')->constrained()->cascadeOnDelete();$t->string('sku')->unique();$t->string('size')->nullable();$t->string('color')->nullable();$t->unsignedBigInteger('price_minor');$t->unsignedInteger('stock')->default(0);$t->boolean('active')->default(false);$t->timestamps();});
 }
 public function down(): void {Schema::dropIfExists('product_variants');Schema::dropIfExists('products');Schema::dropIfExists('collections');}
};