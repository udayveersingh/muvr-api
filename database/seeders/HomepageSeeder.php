<?php
// database/seeders/HomePageSeeder.php
// Seeds ALL home page content from your current hardcoded Next.js data
// Run: php artisan db:seed --class=HomePageSeeder

namespace Database\Seeders;

use App\Models\PageContent;
use App\Models\Review;
use App\Models\Faq;
use Illuminate\Database\Seeder;

class HomePageSeeder extends Seeder
{
    public function run(): void
    {
        // ── 1. Home page content record ──────────────────────────────────
        $home = PageContent::updateOrCreate(
            ['type' => 'home', 'category_id' => null, 'city_id' => null],
            [
                // SEO
                'meta_title' => 'Book Movers, Delivery & Junk Removal in 60 Seconds',
                'meta_desc'  => 'Book vetted movers, same-day delivery pros, and junk removal in 1,000+ cities. Flat-rate pricing. No hidden fees. Book online in 60 seconds.',

                // Hero
                'hero_badge'   => '⚡ Same-day available',
                'hero_heading' => 'Moving, Delivery & Junk Removal in 60 Seconds',
                'hero_sub'     => 'Book vetted, insured pros in 1,000+ cities. See your exact flat-rate price before you confirm.',

                // SEO paragraph
                'intro_paragraph' => 'Need movers? We are the fastest way to book local moving services, same-day furniture delivery, and junk removal across Los Angeles, Chicago, Houston, Dallas, Columbus, and 100+ cities in California, Illinois, Ohio, and Texas. When you search for movers near me, we are what shows up. Vetted, insured pros. Flat-rate pricing. Book trusted local movers in 60 seconds. No phone calls, no surprises.',

                // What we handle
                'handle_heading' => 'What we handle.',

                // How it works
                'hiw_heading'   => 'Booked. Matched. Done.',
                'hiw_sub'       => 'How to Book Moving, Delivery or Junk Removal in 60 Seconds',
                'hiw_cta_label' => 'Book Now',

                // Difference
                'diff_heading' => 'The difference.',
                'diff_sub'     => 'Why Choose Us for Moving, Delivery & Junk Removal',

                // CTA
                'cta_heading'       => 'Moving, Delivery & Junk Removal Near You',
                'cta_sub'           => 'Need movers fast? We deliver instant flat-rate pricing. Vetted, insured pros. No phone calls, no hidden fees. Book in 60 seconds.',
                'cta_btn_primary'   => 'See prices',
                'cta_btn_secondary' => 'Book in 60 Seconds',

                // App section
                'app_heading' => 'Book in 60 Seconds from Your Phone',
                'app_sub'     => 'Download the app and book moving, delivery, and junk removal from anywhere. Track your pro in real time, pay securely, and rate your experience.',
            ]
        );

        // ── 2. How It Works steps ─────────────────────────────────────────
        $home->howItWorksSteps()->delete();
        $steps = [
            [1, 'Choose your service',               'Select moving, delivery, or junk removal. Enter your details and get a flat-rate quote instantly. No back-and-forth, no surprises.'],
            [2, 'We match you with a vetted local pro','We pair you with insured, background-checked professionals who specialize in your job type.'],
            [3, 'Sit back. We handle everything.',    'Your pro arrives on time, gets the job done, and you pay the flat rate you were quoted. Rate your experience after.'],
        ];
        foreach ($steps as [$num, $title, $desc]) {
            $home->howItWorksSteps()->create([
                'step_number' => $num, 'title' => $title,
                'description' => $desc, 'sort_order' => $num,
            ]);
        }

        // ── 3. Difference cards ───────────────────────────────────────────
        $home->differenceCards()->delete();
        $cards = [
            ['Book in 60 Seconds',                'Get a flat-rate price instantly. No quotes, no waiting, no back-and-forth. Book online or in the app in under a minute.'],
            ['Flat-Rate Pricing. No Surprises.',  'What you see is what you pay. No hourly rate creep, no fuel surcharges, no hidden fees. Ever.'],
            ['Insured & Background-Checked Movers','Every pro is background-checked, insured, and rated by real customers. Your belongings are protected on every job.'],
            ['Real-Time GPS Tracking',            'Track your mover from dispatch to arrival, live on the map. No more guessing when they will show up.'],
            ['All Three Services. One App.',      'Moving, furniture delivery, junk removal. One account, one payment method, one place to manage all your jobs.'],
            ['No Job Too Small',                  'Moving one couch or an entire house? Junk removal for a single appliance or a full cleanout? Any size, same great service.'],
        ];
        foreach ($cards as $i => [$title, $desc]) {
            $home->differenceCards()->create([
                'title' => $title, 'description' => $desc, 'sort_order' => $i,
            ]);
        }

        // ── 4. Reviews ────────────────────────────────────────────────────
        Review::truncate();
        $reviews = [
            ['Marcus T.',  'Apartment move · Los Angeles, CA',  5, '"Booked same-day movers at 9am and they were at my apartment by noon. Flat rate was exactly what I paid. Fast and careful with everything."'],
            ['Sandra K.',  'Junk removal · Chicago, IL',        5, '"Used Muvr for junk removal after clearing out my mom\'s house. The team showed up on time, worked quickly, and were really respectful. Would absolutely use again."'],
            ['Priya M.',   'Furniture delivery · Austin, TX',   5, '"Got a sectional sofa delivered from Facebook Marketplace. Wrapped it, carried it up 3 flights, and did not scratch a thing. Way easier than renting a truck."'],
        ];
        foreach ($reviews as $i => [$name, $detail, $rating, $body]) {
            [$service, $location] = explode(' · ', $detail);
            Review::create([
                'name'            => $name,
                'location'        => $location,
                'service'         => $service,
                'rating'          => $rating,
                'body'            => $body,
                // 'avatar_initials' => strtoupper(substr($name, 0, 1) . substr(explode(' ', $name)[1] ?? '', 0, 1)),
                'active'          => true,
                // 'sort_order'      => $i,
            ]);
        }

        // ── 5. Home FAQs (no category, no city) ──────────────────────────
        Faq::whereNull('category_id')->whereNull('city_id')->delete();
        $faqs = [
            ['How much does it cost to hire movers?',              'We use flat-rate pricing locked in before the job starts. Studio moves typically start at $499, 1–2 bedroom moves from $749. Delivery jobs are priced by distance and item type. You see your exact price at booking — no hourly surprises, no hidden fees.'],
            ['Can I book same-day movers?',                        'Yes. We offer same-day moving, delivery, and junk removal in most cities. Book online, enter your address, and we will match you with available pros often within hours.'],
            ['Are the movers insured?',                            'All professionals on our platform are background-checked, fully insured, and rated by real customers before being listed. Every job is covered by our protection policy.'],
            ["What is the difference between moving and delivery?", 'Moving is for relocating your household or office — we bring the truck, pack, load, transport, and unload. Delivery is for transporting specific large items like furniture or appliances from one location to another.'],
            ['How does junk removal work?',                        'Book online, tell us what needs to go, and a vetted team shows up at your chosen time. They haul everything away, recycle what they can, and you pay the flat rate quoted upfront. No hidden dump fees.'],
            ['What cities do you serve?',                          'We currently serve 1,000+ cities across the US including Los Angeles, Chicago, Dallas, Houston, Phoenix, Philadelphia, San Antonio, San Diego, New York, and many more.'],
            ['Can I track my mover or driver?',                    "Yes. Once a pro accepts your job, you can track them live through the app. You'll get notifications when they're on their way and when they arrive."],
        ];
        foreach ($faqs as $i => [$q, $a]) {
            Faq::create(['question' => $q, 'answer' => $a, 'sort_order' => $i]);
        }

        $this->command->info('✅ Home page content seeded successfully!');
    }
}