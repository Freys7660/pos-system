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
        Schema::create('sales_inquiries', function (Blueprint $table) {
            $table->id();
            $table->string('customer');                // Jina la mteja
            $table->string('company');                 // Jina la kampuni
            $table->string('email');                   // Email ya mteja
            $table->string('subject');                 // Mada ya inquiry
            $table->text('message');                   // Ujumbe/maelezo
            $table->date('received_date');             // Tarehe iliyopokelewa inquiry
            $table->enum('status', ['New', 'Contacted', 'In Progress', 'Closed'])->default('New'); // Hali ya inquiry
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales_inquiries');
    }
};
