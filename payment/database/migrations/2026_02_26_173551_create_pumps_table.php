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
        Schema::create('pumps', function (Blueprint $table) {
            $table->id();
            // foreignId creates the link to the stores table
            $table->foreignId('store_id')->constrained('stores');
            $table->integer('pump_number');
            // ENUM restricts the data to these three specific words
            $table->enum('status', ['active', 'maintenance', 'offline'])->default('active');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pumps');
    }
};
