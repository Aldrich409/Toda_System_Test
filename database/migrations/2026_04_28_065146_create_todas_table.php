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
       Schema::create('todas', function (Blueprint $table) {
        $table->id();
        $table->string('name')->unique(); // e.g., "Angono Market TODA"
        $table->string('president_name');
        $table->string('contact_number');
        $table->string('terminal_location'); // Physical pila location
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('todas');
    }
};
