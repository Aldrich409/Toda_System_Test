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
      Schema::create('tricycles', function (Blueprint $table) {
        $table->id();
        $table->foreignId('driver_id')->constrained()->cascadeOnDelete();
        $table->string('body_number')->unique(); // The LGU assigned number
        $table->string('plate_number')->unique();
        $table->date('franchise_expiry_date'); // To trigger renewal SMS/Emails
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tricycles');
    }
};
