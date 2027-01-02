<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->string('photo_path')->nullable()->after('full_name');
            $table->string('kia_number', 80)->nullable()->after('birth_date');
            $table->string('birth_certificate_number', 100)->nullable()->after('kia_number');
            $table->string('parent_password')->nullable()->after('parent_whatsapp');
        });

        // Existing student records also receive the requested initial parent password.
        DB::table('students')->whereNull('parent_password')->update(['parent_password' => Hash::make('12345678')]);
    }

    public function down(): void
    {
        Schema::table('students', function (Blueprint $table) {
            $table->dropColumn(['photo_path', 'kia_number', 'birth_certificate_number', 'parent_password']);
        });
    }
};
