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
        Schema::create('payments', function (Blueprint $table) {
            // 1. BIGINT for billions of rows
            $table->bigIncrements('id');

            // 2. UUID for the unique transaction fingerprint
            $table->uuid('transaction_id')->unique();

            $table->foreignId('store_id')->index(); // index() makes searching fast
            $table->foreignId('pump_id')->nullable();

            // 3. DECIMAL for financial accuracy (10 digits total, 2 after the dot)
            $table->decimal('amount', 10, 2);
            $table->string('currency', 3)->default('USD');

            $table->enum('status', ['PENDING', 'COMPLETED', 'FAILED'])->default('PENDING')->index();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('payments');
    }
};
