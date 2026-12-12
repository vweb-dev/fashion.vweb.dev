<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
public function up():void {Schema::create('media_assets',function(Blueprint $t){$t->id();$t->string('path')->unique();$t->string('kind',10);$t->string('title',120);$t->string('alt',255)->nullable();$t->string('placement',20)->default('library');$t->unsignedInteger('position')->default(0);$t->boolean('active')->default(false);$t->timestamps();});}
public function down():void{Schema::dropIfExists('media_assets');}
};