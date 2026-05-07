<?php
// database/migrations/xxxx_add_home_fields_to_page_contents.php
// Adds all home page specific content fields to your existing page_contents table
// Run: php artisan migrate

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('page_contents', function (Blueprint $table) {

            // ── Hero section ──────────────────────────────────────────────
            // hero_heading, hero_sub already exist in your schema ✓
            $table->string('hero_badge')->nullable()->after('hero_sub');
            // e.g. "⚡ Same-day available"

            // ── SEO intro paragraph ───────────────────────────────────────
            // intro_paragraph already exists ✓

            // ── "What we handle" section ──────────────────────────────────
            $table->string('handle_heading')->nullable()->after('intro_paragraph');
            // e.g. "What we handle."

            // ── How it works section ──────────────────────────────────────
            $table->string('hiw_heading')->nullable();
            $table->string('hiw_sub')->nullable();
            $table->string('hiw_cta_label')->nullable();
            // Steps are stored in a separate `how_it_works_steps` table

            // ── "The Difference" section ──────────────────────────────────
            $table->string('diff_heading')->nullable();
            $table->string('diff_sub')->nullable();
            // Cards stored in `difference_cards` table

            // ── CTA Banner ────────────────────────────────────────────────
            // cta_heading, cta_sub already exist ✓
            $table->string('cta_btn_primary')->nullable();
            // e.g. "See prices"
            $table->string('cta_btn_secondary')->nullable();
            // e.g. "Book in 60 Seconds"

            // ── App download section ──────────────────────────────────────
            $table->string('app_heading')->nullable();
            $table->text('app_sub')->nullable();
            $table->string('app_badge_label')->nullable();
            // e.g. "⚡ Same-day available"
        });
       
    }

    public function down(): void
    {
        Schema::table('page_contents', function (Blueprint $table) {
            $table->dropColumn([
                'hero_badge', 'handle_heading',
                'hiw_heading', 'hiw_sub', 'hiw_cta_label',
                'diff_heading', 'diff_sub',
                'cta_btn_primary', 'cta_btn_secondary',
                'app_heading', 'app_sub', 'app_badge_label',
            ]);
        });
    }
};