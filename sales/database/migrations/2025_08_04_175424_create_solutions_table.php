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
        Schema::create('solutions', function (Blueprint $table) {
            $table->id();

            $table->string('subject'); // Jina la solution
            $table->text('details');   // Maelezo ya solution

            $table->enum('status', ['Draft', 'Published', 'Archived'])->default('Draft'); // Status ya solution

            $table->text('description')->nullable(); // Maelezo ya ziada, optional

            $table->date('last_modified'); // Tarehe ya mwisho ya kuhaririwa

            $table->timestamps(); // created_at na updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('solutions');
    }
};
