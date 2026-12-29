<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            // Nominal SPP ditetapkan per siswa oleh admin, bukan berdasarkan kelompok usia.
            $table->unsignedBigInteger('monthly_spp')->default(0)->after('age_group_id');
        });
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn('monthly_spp');
        });
    }
};
