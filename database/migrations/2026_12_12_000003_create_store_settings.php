<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up():void {Schema::create('store_settings',function(Blueprint $t){$t->id();$t->string('key')->unique();$t->text('value')->nullable();$t->timestamps();});Schema::table('products',fn(Blueprint $t)=>$t->string('image_path')->nullable());Schema::table('collections',fn(Blueprint $t)=>$t->string('image_path')->nullable());}
public function down():void {Schema::table('products',fn(Blueprint $t)=>$t->dropColumn('image_path'));Schema::table('collections',fn(Blueprint $t)=>$t->dropColumn('image_path'));Schema::dropIfExists('store_settings');}
};