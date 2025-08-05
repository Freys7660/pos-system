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
        Schema::create('cases', function (Blueprint $table) {
            $table->id();

            $table->string('subject'); // Case subject
            $table->string('customer'); // Customer name or identifier

            $table->enum('priority', ['High', 'Medium', 'Low'])->default('Medium'); // Priority
            $table->enum('status', ['New', 'In Progress', 'Escalated', 'Closed'])->default('New'); // Status

            $table->text('description'); // Case description

            $table->date('opened_date'); // Date case was opened

            $table->timestamps(); // created_at, updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cases');
    }
};
