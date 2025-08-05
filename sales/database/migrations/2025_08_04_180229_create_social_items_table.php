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
        Schema::create('social_items', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->string('author');
            $table->enum('platform', ['Twitter', 'Facebook', 'Instagram', 'LinkedIn', 'Eventbrite', 'Other']);
            $table->enum('status', ['Draft', 'Published', 'Scheduled', 'Cancelled'])->default('Draft');
            $table->date('social_date');
            $table->text('content')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('social_items');
    }
};
