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
        Schema::create('difference_cards', function (Blueprint $table) {
            $table->id();

             // Which page_content record this card belongs to
            // e.g. the home page "The Difference" section
            $table->foreignId('page_content_id')
                  ->constrained('page_contents')
                  ->cascadeOnDelete();
 
            // Card title — e.g. "Book in 60 Seconds"
            $table->string('title');
 
            // Card description — e.g. "Get a flat-rate price instantly..."
            $table->text('description');
 
            // For drag-and-drop reordering in Filament
            $table->unsignedInteger('sort_order')->default(0);
 
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('difference_cards');
    }
};
