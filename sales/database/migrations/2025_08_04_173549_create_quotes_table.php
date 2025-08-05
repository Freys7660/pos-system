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
        Schema::create('quotes', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Quote Name
            $table->string('customer'); // Customer name
            $table->decimal('amount', 10, 2); // Quote amount
            $table->date('valid_until'); // Valid until date
            $table->enum('status', ['Draft', 'Sent', 'Accepted', 'Rejected']); // Quote status
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('quotes');
    }
};
