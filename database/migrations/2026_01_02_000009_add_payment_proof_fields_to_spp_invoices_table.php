<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('spp_invoices', function (Blueprint $table) {
            $table->string('proof_path')->nullable();
            $table->unsignedBigInteger('proof_amount')->nullable();
            $table->enum('proof_status', ['none', 'pending', 'approved', 'rejected'])->default('none');
            $table->timestamp('proof_uploaded_at')->nullable();
            $table->text('proof_note')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('spp_invoices', function (Blueprint $table) {
            $table->dropColumn(['proof_path', 'proof_amount', 'proof_status', 'proof_uploaded_at', 'proof_note']);
        });
    }
};
