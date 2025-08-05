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
        Schema::create('invoices', function (Blueprint $table) {
            $table->id();
            $table->string('customer');              // Jina la mteja
            $table->string('invoice_number')->unique();  // Nambari ya invoice, unique ili kuzuia duplicates
            $table->decimal('amount', 12, 2);        // Kiasi (decimal 12 digits, 2 decimal places)
            $table->date('invoice_date');             // Tarehe ya invoice
            $table->date('due_date');                 // Tarehe ya mwisho wa malipo (due date)
            $table->enum('status', ['Pending', 'Paid', 'Overdue'])->default('Pending');  // Status ya invoice
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('invoices');
    }
};
