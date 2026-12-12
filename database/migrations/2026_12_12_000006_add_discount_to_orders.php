<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
 public function up():void {Schema::table('orders',fn(Blueprint $t)=>$t->unsignedBigInteger('discount_minor')->default(0));}
 public function down():void {Schema::table('orders',fn(Blueprint $t)=>$t->dropColumn('discount_minor'));}
};
