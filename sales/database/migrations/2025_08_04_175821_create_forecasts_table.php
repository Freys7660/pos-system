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
        Schema::create('forecasts', function (Blueprint $table) {
            $table->id();

            $table->string('title');
            $table->string('owner');
            $table->string('period');
            $table->decimal('revenue_target', 15, 2); // Big enough for large money amounts

            $table->enum('status', [
                'Draft',
                'In Review',
                'Approved',
                'Archived',
            ])->default('Draft');

            $table->text('description')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forecasts');
    }
};
