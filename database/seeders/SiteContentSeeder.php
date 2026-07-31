<?php

namespace Database\Seeders;

use App\Models\BlogPost;
use App\Models\Category;
use App\Models\DeliveryArea;
use App\Models\DeliveryZone;
use App\Models\Faq;
use App\Models\Product;
use App\Models\SiteSetting;
use App\Models\Testimonial;
use Illuminate\Database\Seeder;

class SiteContentSeeder extends Seeder
{
    public function run(): void
    {
        $this->settings();
        $this->products();
        $this->delivery();
        $this->faqs();
        $this->blog();
        $this->testimonials();
    }

    /** Translate config('muratina') defaults into site_settings rows. */
    protected function settings(): void
    {
        $rows = [
            // brand
            ['key' => 'brand.name',        'value' => config('muratina.brand.name'),        'type' => 'text', 'group' => 'brand'],
            ['key' => 'brand.tagline',     'value' => config('muratina.brand.tagline'),     'type' => 'text', 'group' => 'brand'],
            ['key' => 'brand.short',       'value' => config('muratina.brand.short'),       'type' => 'text', 'group' => 'brand'],
            ['key' => 'brand.established', 'value' => config('muratina.brand.established'), 'type' => 'text', 'group' => 'brand'],
            // contact
            ['key' => 'contact.whatsapp',         'value' => config('muratina.contact.whatsapp'),         'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact.whatsapp_display', 'value' => config('muratina.contact.whatsapp_display'), 'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact.phone',            'value' => config('muratina.contact.phone'),            'type' => 'text', 'group' => 'contact'],
            ['key' => 'contact.email',            'value' => config('muratina.contact.email'),            'type' => 'email', 'group' => 'contact'],
            ['key' => 'contact.address',          'value' => config('muratina.contact.address'),          'type' => 'text', 'group' => 'contact'],
            // hours
            ['key' => 'hours.orders.days',        'value' => config('muratina.hours.orders.days'),        'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.orders.hours',       'value' => config('muratina.hours.orders.hours'),       'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.orders.description', 'value' => config('muratina.hours.orders.description'), 'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.delivery.days',        'value' => config('muratina.hours.delivery.days'),        'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.delivery.description', 'value' => config('muratina.hours.delivery.description'), 'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.cutoff.day',  'value' => config('muratina.hours.cutoff.day'),  'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.cutoff.time', 'value' => config('muratina.hours.cutoff.time'), 'type' => 'text', 'group' => 'hours'],
            ['key' => 'hours.cutoff.note', 'value' => config('muratina.hours.cutoff.note'), 'type' => 'text', 'group' => 'hours'],
            // social
            ['key' => 'social.instagram', 'value' => config('muratina.social.instagram'), 'type' => 'url', 'group' => 'social'],
            ['key' => 'social.facebook',  'value' => config('muratina.social.facebook'),  'type' => 'url', 'group' => 'social'],
            ['key' => 'social.tiktok',    'value' => config('muratina.social.tiktok'),    'type' => 'url', 'group' => 'social'],
            // hero section (new) - for homepage hero
            ['key' => 'hero.title',              'value' => config('muratina.hero.title', 'Welcome to Muratina'),              'type' => 'text', 'group' => 'hero'],
            ['key' => 'hero.subtitle',           'value' => config('muratina.hero.subtitle', 'Authentic Kikuyu Brew in Nairobi'),           'type' => 'text', 'group' => 'hero'],
            ['key' => 'hero.image',              'value' => config('muratina.hero.image', 'images/products/welcome.jpg'),              'type' => 'text', 'group' => 'hero'],
            ['key' => 'hero.button_text',        'value' => config('muratina.hero.button_text', 'Shop Now'),        'type' => 'text', 'group' => 'hero'],
            ['key' => 'hero.button_url',         'value' => config('muratina.hero.button_url', '/shop'),         'type' => 'text', 'group' => 'hero'],
            // about page content (new)
            ['key' => 'about.title',             'value' => config('muratina.about.title', 'Our Story'),             'type' => 'text', 'group' => 'about'],
            ['key' => 'about.mission',           'value' => config('muratina.about.mission', 'Preserving authentic Kikuyu brewing traditions.'),           'type' => 'text', 'group' => 'about'],
            ['key' => 'about.vision',            'value' => config('muratina.about.vision', 'To bring authentic muratina across Nairobi.'),            'type' => 'text', 'group' => 'about'],
            ['key' => 'about.story',             'value' => config('muratina.about.story', 'Handcrafted traditional Kikuyu brew in calabash gourds.'),             'type' => 'text', 'group' => 'about'],
            // contact page content (new) - distinct from contact under main group
            ['key' => 'contact.page_title',      'value' => config('muratina.contact.page_title', 'Contact Us'),      'type' => 'text', 'group' => 'contact_page'],
            ['key' => 'contact.whatsapp_number', 'value' => config('muratina.contact.whatsapp_number', '+254700000000'), 'type' => 'text', 'group' => 'contact_page'],
            ['key' => 'contact.phone_number',    'value' => config('muratina.contact.phone_number', '+254 700 000 000'),    'type' => 'text', 'group' => 'contact_page'],
            ['key' => 'contact.email_address',   'value' => config('muratina.contact.email_address', 'hello@muratina.ke'),   'type' => 'email', 'group' => 'contact_page'],
            ['key' => 'contact.delivery_hours',  'value' => config('muratina.contact.delivery_hours', 'Saturday & Sunday'),  'type' => 'text', 'group' => 'contact_page'],
            ['key' => 'contact.ordering_info',   'value' => config('muratina.contact.ordering_info', 'Order Mon-Fri via WhatsApp, delivered Sat-Sun.'),   'type' => 'text', 'group' => 'contact_page'],
            // footer content (new)
            ['key' => 'footer.copyright_text',   'value' => config('muratina.footer.copyright_text', '© ' . date('Y') . ' Muratina. All rights reserved.'),   'type' => 'text', 'group' => 'footer'],
            ['key' => 'footer.delivery_info',    'value' => config('muratina.footer.delivery_info', 'Weekend delivery across Greater Nairobi!'),    'type' => 'text', 'group' => 'footer'],
            ['key' => 'footer.contact_info',     'value' => config('muratina.footer.contact_info', 'WhatsApp: +254700000000 | Email: hello@muratina.ke'),     'type' => 'text', 'group' => 'footer'],
            ['key' => 'footer.about_summary',    'value' => config('muratina.footer.about_summary', 'Traditional Kikuyu honey brew fermented in calabash gourds.'),     'type' => 'text', 'group' => 'footer'],
        ];

        foreach ($rows as $r) {
            SiteSetting::updateOrCreate(['key' => $r['key']], $r);
        }
    }

    /** Products seeded from the original config. */
    protected function products(): void
    {
        Category::firstOrCreate(['slug' => 'bottles'],  ['name' => 'Bottles', 'sort' => 1]);
        Category::firstOrCreate(['slug' => 'packs'],    ['name' => 'Packs',   'sort' => 2]);

        $products = config('muratina.products');
        foreach ($products as $i => $p) {
            Product::updateOrCreate(
                ['slug' => $p['slug']],
                [
                    'name'        => $p['name'],
                    'size'        => $p['size'],
                    'price'       => $p['price'],
                    'currency'    => $p['currency'],
                    'tagline'     => $p['tagline'],
                    'description' => $p['description'],
                    'image'       => $p['image'],
                    'badge'       => $p['badge'] ?? null,
                    'stock'       => $p['stock'] ?? 'In Stock',
                    'abv'         => $p['abv'] ?? null,
                    'is_featured' => true,
                    'sort'        => $i,
                    'category_id' => Category::where('slug', 'packs')->first()?->id,
                ]
            );
        }
    }

    /** Delivery zones + areas. */
    protected function delivery(): void
    {
        foreach (config('muratina.delivery.zones') as $code => $z) {
            $zone = DeliveryZone::updateOrCreate(
                ['code' => $code],
                [
                    'name'    => $z['name'],
                    'fee'     => $z['fee'],
                    'free_at' => $z['free_at'],
                    'sort'    => (int) substr($code, -1), // zone_a→1, zone_b→2 etc.
                ]
            );

            // Wipe + re-seed areas so repeat seeding is stable
            $zone->areas()->delete();
            foreach ($z['areas'] as $i => $area) {
                DeliveryArea::create([
                    'delivery_zone_id' => $zone->id,
                    'name'             => $area,
                    'sort'             => $i,
                ]);
            }
        }
    }

    /** FAQs grouped by category. */
    protected function faqs(): void
    {
        $faqs = [
            [
                'category' => 'About the brew',
                'items' => [
                    ['q' => 'What is muratina?', 'a' => 'Muratina is a traditional Kikuyu alcoholic brew made from honey, water, and a herbal mix called <em>miti</em>. It ferments inside a dried calabash gourd for two to three weeks before bottling.'],
                    ['q' => 'How strong is muratina?', 'a' => "Our Classic and Ceremony pack are about 5% ABV. The Premium, aged longer, is around 6% ABV."],
                    ['q' => 'What does it taste like?', 'a' => "Lightly sweet, smooth, with a faint herbal finish and natural effervescence. Closer to a craft mead than to spirits."],
                    ['q' => 'Is it legal in Kenya?', 'a' => "Yes. We operate fully within Kenyan alcohol regulations and verify age 18+ at every point of sale."],
                ],
            ],
            [
                'category' => 'Ordering & delivery',
                'items' => [
                    ['q' => 'How do I order?', 'a' => 'Tap any "Order on WhatsApp" button — your selected product and price pre-fills a message in WhatsApp.'],
                    ['q' => 'When can I order?', 'a' => "Monday to Friday, 8 AM – 6 PM. After Friday 2 PM your order joins next weekend's batch."],
                    ['q' => 'When do you deliver?', 'a' => "Saturday or Sunday, anywhere in Greater Nairobi."],
                    ['q' => 'How do I pay?', 'a' => "Cash on delivery or M-Pesa (Till number shared at confirmation)."],
                ],
            ],
            [
                'category' => 'Storage & shelf life',
                'items' => [
                    ['q' => 'How long does muratina last?', 'a' => "Unopened: 6 months in a cool dark place. Once opened: keep refrigerated and drink within 3 days."],
                    ['q' => 'How should I store it?', 'a' => "Upright, away from direct sunlight. No need to refrigerate until opened."],
                    ['q' => 'Does it need to be chilled?', 'a' => "Best served chilled, around 6–8°C. Ice is welcome for the Classic; the Premium is great at cellar temperature too."],
                ],
            ],
        ];

        Faq::query()->delete(); // stable reseed
        foreach ($faqs as $group) {
            foreach ($group['items'] as $i => $item) {
                Faq::create([
                    'category' => $group['category'],
                    'question' => $item['q'],
                    'answer'   => $item['a'],
                    'sort'     => $i,
                ]);
            }
        }
    }

    /** Blog posts seeded from the old _posts.php. */
    protected function blog(): void
    {
        $posts = include resource_path('views/blog/_posts.php');

        BlogPost::query()->delete();
        foreach ($posts as $i => $p) {
            BlogPost::create([
                'title'        => $p['title'],
                'slug'         => $p['slug'],
                'category'     => $p['category'],
                'excerpt'      => $p['excerpt'],
                'body'         => trim($p['body']),
                'reading_time' => $p['reading_time'],
                'image'        => $p['image'],
                'published_at' => $p['date'] . ' 00:00:00',
                'sort'         => $i,
            ]);
        }
    }

    /** Sample video testimonials — admins replace with real uploads in /admin. */
    protected function testimonials(): void
    {
        $items = [
            [
                'name'     => 'Wanjiku M.',
                'location' => 'Nairobi · Karen',
                'rating'   => 5,
                'quote'    => "First time trying real muratina and it tasted exactly like my grandmother's — smooth, herbal, nothing bitter.",
                'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerJoyrides.mp4',
                'poster'   => null,
            ],
            [
                'name'     => 'Brian K.',
                'location' => 'Westlands',
                'rating'   => 5,
                'quote'    => "Weekend delivery was on time. The ceremony pack bought for our family get-together was a hit.",
                'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerEscapes.mp4',
                'poster'   => null,
            ],
            [
                'name'     => 'Achieng O.',
                'location' => 'Kileleshwa',
                'rating'   => 4,
                'quote'    => "Smooth ordering on WhatsApp. The premium bottle is what they should keep stock on.",
                'video'    => 'https://commondatastorage.googleapis.com/gtv-videos-bucket/sample/ForBiggerFun.mp4',
                'poster'   => null,
            ],
        ];

        Testimonial::query()->delete();
        foreach ($items as $i => $t) {
            Testimonial::create($t + ['sort' => $i, 'is_active' => true]);
        }
    }
}
