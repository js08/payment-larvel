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



        Schema::create('stores', function (Blueprint $table) {
            $table->id(); // This creates an INT AUTO_INCREMENT PRIMARY KEY
            $table->string('store_code', 50)->unique(); // 'TX-IRVING-001'
            $table->string('location_name', 255);
            $table->timestamps(); // Creates created_at and updated_at automatically
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stores');
    }
};
