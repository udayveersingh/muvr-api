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
        Schema::create('how_it_works_steps', function (Blueprint $table) {
            $table->id();

             // Which page_content record this step belongs to
            // e.g. the home page content, or a category page content
            $table->foreignId('page_content_id')
                  ->constrained('page_contents')
                  ->cascadeOnDelete();
 
            // Step number shown in the circle (1, 2, 3)
            $table->unsignedTinyInteger('step_number');
 
            // Step title — e.g. "Get Your Quote"
            $table->string('title');
 
            // Step description — e.g. "Tell us your pickup and drop-off..."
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
        Schema::dropIfExists('how_it_works_steps');
    }
};
