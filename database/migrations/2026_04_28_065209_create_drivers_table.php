<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
       Schema::create('drivers', function (Blueprint $table) {
        $table->id();
        $table->foreignId('toda_id')->constrained()->cascadeOnDelete();
        $table->string('first_name');
        $table->string('last_name');
        $table->string('license_number')->unique();
        $table->string('contact_number');
        $table->string('qr_code_hash')->nullable()->unique(); // For commuter scanning
        $table->enum('status', ['active', 'suspended', 'revoked'])->default('active');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('drivers');
    }
};
