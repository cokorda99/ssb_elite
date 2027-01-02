<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('tournaments', function (Blueprint $table) {
            $table->id();
            $table->string('title', 180);
            $table->string('banner_path')->nullable();
            $table->dateTime('event_at');
            $table->string('location', 180);
            $table->text('description');
            $table->string('age_level', 120);
            $table->enum('status', ['draft', 'published'])->default('published');
            $table->timestamps();
        });
    }

    public function down(): void { Schema::dropIfExists('tournaments'); }
};
