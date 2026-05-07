<?php
// app/Http/Controllers/Api/HomeController.php
// Single endpoint: GET /api/home-page
// Returns EVERYTHING the Next.js home page needs in one call
// Next.js caches this for 1 hour (ISR) — fast + always fresh

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\PageContent;
use App\Models\Category;
use App\Models\City;
use App\Models\Review;
use App\Models\Faq;
use App\Models\TrustStat;
use Illuminate\Http\JsonResponse;

class HomeController extends Controller
{
    public function index(): JsonResponse
    {
        // 1. Home page content (hero, headings, CTAs, SEO)
        $content = PageContent::home()
            ->with(['howItWorksSteps', 'differenceCards'])
            ->first();

        // 2. Categories with their top services (for "What we handle" section)
        $categories = Category::where('active', true)
            ->orderBy('sort_order')
            ->with([
                'services' => fn($q) => $q->where('active', true)
                                          ->orderBy('sort_order')
                                          ->take(12),
            ])
            ->get()
            ->map(fn($cat) => [
                'id'          => $cat->id,
                'name'        => $cat->name,
                'slug'        => $cat->slug,
                'icon'        => $cat->icon,
                'description' => $cat->description,
                'services'    => $cat->services->map(fn($svc) => [
                    'name' => $svc->name,
                    'slug' => $svc->slug,
                    'icon' => $svc->icon,
                ]),
            ]);

        // 3. Featured cities (for city search section)
        $cities = City::where('active', true)
            ->orderByDesc('population')
            ->take(12)
            ->get()
            ->map(fn($c) => [
                'name'      => $c->name,
                'slug'      => $c->slug,
                'state'     => $c->state,
                'stateCode' => $c->state_code,
            ]);

        // 4. Trust stats (stats bar)
        $trustStats = TrustStat::orderBy('sort_order')
            ->get()
            ->map(fn($s) => [
                'value' => $s->value,
                'label' => $s->label,
            ]);

        // 5. Reviews
        $reviews = Review::active()
            ->take(3)
            ->get()
            ->map(fn($r) => [
                'name'    => $r->name,
                'detail'  => "{$r->service} · {$r->location}",
                'rating'  => $r->rating,
                'body'    => $r->body,
            ]);

        // 6. FAQs (home-level: no category, no city)
        $faqs = Faq::home()
            ->orderBy('sort_order')
            ->get()
            ->map(fn($f) => [
                'q' => $f->question,
                'a' => $f->answer,
            ]);

        return response()->json([
            // Page-level SEO
            'meta' => [
                'title'       => $content?->meta_title       ?? 'Book Movers, Delivery & Junk Removal in 60 Seconds',
                'description' => $content?->meta_desc        ?? 'Book vetted movers, same-day delivery pros, and junk removal in 1,000+ cities.',
            ],

            // Hero section
            'hero' => [
                'badge'   => $content?->hero_badge   ?? '⚡ Same-day available',
                'heading' => $content?->hero_heading  ?? 'Moving, Delivery & Junk Removal in 60 Seconds',
                'sub'     => $content?->hero_sub      ?? 'Book vetted, insured pros in 1,000+ cities.',
            ],

            // SEO intro paragraph (below trust bar)
            'intro_paragraph' => $content?->intro_paragraph ?? '',

            // "What we handle" section
            'handle' => [
                'heading'    => $content?->handle_heading    ?? 'What we handle.',
                'categories' => $categories,
            ],

            // How it works
            'how_it_works' => [
                'heading'   => $content?->hiw_heading    ?? 'Booked. Matched. Done.',
                'sub'       => $content?->hiw_sub        ?? 'How to Book in 60 Seconds',
                'cta_label' => $content?->hiw_cta_label  ?? 'Book Now',
                'steps'     => $content?->howItWorksSteps->map(fn($s) => [
                    'number'      => $s->step_number,
                    'title'       => $s->title,
                    'description' => $s->description,
                ]) ?? [],
            ],

            // "The Difference" section
            'difference' => [
                'heading' => $content?->diff_heading ?? 'The difference.',
                'sub'     => $content?->diff_sub     ?? 'Why Choose Us for Moving, Delivery & Junk Removal',
                'cards'   => $content?->differenceCards->map(fn($c) => [
                    'title'       => $c->title,
                    'description' => $c->description,
                ]) ?? [],
            ],

            // Trust stats bar
            'trust_stats' => $trustStats,

            // Cities
            'cities' => $cities,

            // Reviews
            'reviews' => $reviews,

            // FAQs
            'faqs' => $faqs,

            // CTA banner
            'cta' => [
                'heading'      => $content?->cta_heading       ?? 'Moving, Delivery & Junk Removal Near You',
                'sub'          => $content?->cta_sub           ?? 'Need movers fast? Instant flat-rate pricing. Book in 60 seconds.',
                'btn_primary'  => $content?->cta_btn_primary   ?? 'See prices',
                'btn_secondary'=> $content?->cta_btn_secondary ?? 'Book in 60 Seconds',
            ],

            // App download section
            'app_section' => [
                'heading'     => $content?->app_heading      ?? 'Book in 60 Seconds from Your Phone',
                'sub'         => $content?->app_sub          ?? 'Download the app and book moving, delivery, and junk removal from anywhere.',
                'badge_label' => $content?->app_badge_label  ?? 'Mobile app',
            ],
        ]);
    }
}