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
        Schema::create('page_contents', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // category, service, city page etc

            $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('city_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('service_id')->nullable()->constrained()->nullOnDelete();

            $table->string('hero_heading')->nullable();
            $table->string('hero_sub')->nullable();

            $table->string('meta_title')->nullable();
            $table->text('meta_desc')->nullable();

            $table->text('intro_paragraph')->nullable();

            $table->string('services_heading')->nullable();
            $table->string('services_sub')->nullable();

            $table->string('pricing_heading')->nullable();
            $table->string('pricing_sub')->nullable();
            $table->text('pricing_note')->nullable();

            $table->string('why_heading')->nullable();
            $table->string('why_sub')->nullable();

            $table->string('cta_heading')->nullable();
            $table->string('cta_sub')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('page_contents');
    }
};
