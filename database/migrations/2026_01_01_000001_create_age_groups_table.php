<?php
use Illuminate\Database\Migrations\Migration; use Illuminate\Database\Schema\Blueprint; use Illuminate\Support\Facades\Schema;
return new class extends Migration { public function up(): void { Schema::create('age_groups',function(Blueprint $t){$t->id();$t->string('name',80)->unique();$t->unsignedTinyInteger('min_age');$t->unsignedTinyInteger('max_age');$t->unsignedBigInteger('monthly_fee')->default(0);$t->text('description')->nullable();$t->boolean('is_active')->default(true);$t->timestamps();}); } public function down(): void {Schema::dropIfExists('age_groups');} };
