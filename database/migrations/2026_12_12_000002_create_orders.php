<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up():void {
Schema::create('orders',function(Blueprint $t){$t->id();$t->uuid('reference')->unique();$t->uuid('checkout_token')->unique();$t->string('name');$t->string('email');$t->string('phone',40);$t->text('address');$t->string('city');$t->string('currency',3);$t->unsignedBigInteger('total_minor');$t->string('status')->default('pending');$t->string('payment_method')->default('cod');$t->timestamps();});
Schema::create('order_items',function(Blueprint $t){$t->id();$t->foreignId('order_id')->constrained()->cascadeOnDelete();$t->foreignId('product_variant_id')->nullable()->constrained()->nullOnDelete();$t->string('name');$t->string('sku');$t->unsignedInteger('quantity');$t->unsignedBigInteger('price_minor');$t->timestamps();});
}
public function down():void{Schema::dropIfExists('order_items');Schema::dropIfExists('orders');}
};