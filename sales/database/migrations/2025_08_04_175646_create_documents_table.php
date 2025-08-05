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
        Schema::create('documents', function (Blueprint $table) {
            $table->id();

            $table->string('title');             // Document title
            $table->string('author');            // Author of the document
            $table->enum('type', [               // Type of document
                'Report',
                'Proposal',
                'Manual',
                'Policy',
                'Other'
            ])->default('Other');

            $table->enum('status', [             // Status of the document
                'Draft',
                'In Review',
                'Final',
                'Archived'
            ])->default('Draft');

            $table->date('creation_date');      // Creation date of document

            $table->text('description')->nullable(); // Optional description/summary

            $table->timestamps();                // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
