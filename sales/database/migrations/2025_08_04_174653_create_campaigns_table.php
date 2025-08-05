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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Jina la campaign
            $table->decimal('budget', 15, 2);    // Bajeti (decimal, max 15 digits, 2 decimals)
            $table->date('start_date');          // Tarehe ya kuanza
            $table->date('end_date');            // Tarehe ya kuisha
            $table->text('goal');                 // Maelezo / lengo
            $table->enum('status', ['Planned', 'Active', 'Completed', 'Canceled'])->default('Planned'); // Hali ya campaign
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
