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
        Schema::create('price_books', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Price Book Name
            $table->enum('status', ['Active', 'Inactive', 'Archived'])->default('Active'); // Status
            $table->date('start_date'); // Start Date
            $table->date('end_date')->nullable(); // End Date (optional)
            $table->text('description')->nullable(); // Description (optional)
            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('price_books');
    }
};
