<?php

namespace App\Http\Controllers;

use App\Models\BlogPost;
use App\Models\Faq;
use App\Models\Product;
use App\Models\Testimonial;
use Illuminate\Http\Request;
use Illuminate\Http\Response;

class PageController extends Controller
{
    public function home()
    {
        $featured   = Product::ordered()->get();
        $testimonials = Testimonial::active()->ordered()->limit(6)->get();

        // Load hero settings from database
        $hero = [
            'title'      => \App\Models\SiteSetting::where('key', 'hero.title')->first()?->value ?? 'Welcome to Muratina',
            'subtitle'   => \App\Models\SiteSetting::where('key', 'hero.subtitle')->first()?->value ?? 'Authentic Kikuyu Brew in Nairobi',
            'image'      => \App\Models\SiteSetting::where('key', 'hero.image')->first()?->value ?? 'images/products/welcome.jpg',
            'button_text'=> \App\Models\SiteSetting::where('key', 'hero.button_text')->first()?->value ?? 'Shop Now',
            'button_url' => \App\Models\SiteSetting::where('key', 'hero.button_url')->first()?->value ?? route('shop'),
        ];

        return view('pages.home', compact('featured', 'testimonials', 'hero'));
    }
    public function shop()
    {
        $products = Product::ordered()->get();
        return view('pages.shop', compact('products'));
    }
    public function about()
    {
        // Load about settings from database
        $about = [
            'title'   => \App\Models\SiteSetting::where('key', 'about.title')->first()?->value ?? 'About Us',
            'mission' => \App\Models\SiteSetting::where('key', 'about.mission')->first()?->value ?? 'Make authentic muratina accessible to every Nairobi household — without losing the cultural soul of the brew.',
            'vision'  => \App\Models\SiteSetting::where('key', 'about.vision')->first()?->value ?? 'A future where Kikuyu heritage brews travel the world, sourced directly from the villages that invented them.',
            'story'   => \App\Models\SiteSetting::where('key', 'about.story')->first()?->value ?? 'Handcrafted traditional Kikuyu brew in calabash gourds.',
        ];

        return view('pages/about', compact('about'));
    }
    public function delivery() { return view('pages.delivery'); }
    public function faq()
    {
        $faqs = Faq::orderBy('category')->orderBy('sort')->get()->groupBy('category');
        return view('pages.faq', compact('faqs'));
    }
    public function contact()  { return view('pages.contact'); }

    public function product(string $slug)
    {
        $product = Product::where('slug', $slug)->first();
        if (!$product) {
            abort(404);
        }
        return view('pages.product', compact('product'));
    }

    public function blogIndex()
    {
        $posts = BlogPost::whereNotNull('published_at')
            ->where('published_at', '<=', now())
            ->orderByDesc('published_at')
            ->orderBy('sort')
            ->get();
        return view('blog.index', compact('posts'));
    }

    public function blogShow(string $slug)
    {
        $post = BlogPost::where('slug', $slug)->whereNotNull('published_at')->firstOrFail();
        return view('blog.show', compact('post'));
    }

    public function sitemap()
    {
        $cfg = config('muratina');
        $base = rtrim($cfg['seo']['site_url'], '/');

        $urls = [
            ''              => ['priority' => '1.0', 'changefreq' => 'weekly'],
            '/shop'         => ['priority' => '0.9', 'changefreq' => 'weekly'],
            '/about'        => ['priority' => '0.7', 'changefreq' => 'monthly'],
            '/delivery'     => ['priority' => '0.9', 'changefreq' => 'monthly'],
            '/faq'          => ['priority' => '0.7', 'changefreq' => 'monthly'],
            '/contact'      => ['priority' => '0.6', 'changefreq' => 'monthly'],
            '/blog'         => ['priority' => '0.8', 'changefreq' => 'weekly'],
        ];

        // Get products from database for sitemap
        $products = Product::select('slug')->get();
        foreach ($products as $p) {
            $urls['/product/' . $p->slug] = ['priority' => '0.8', 'changefreq' => 'weekly'];
        }

        foreach (include resource_path('views/blog/_posts.php') as $post) {
            $urls['/blog/' . $post['slug']] = ['priority' => '0.6', 'changefreq' => 'monthly'];
        }

        $xml = '<?xml version="1.0" encoding="UTF-8"?>' . "\n";
        $xml .= '<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">' . "\n";
        foreach ($urls as $path => $meta) {
            $xml .= "  <url>\n";
            $xml .= '    <loc>' . htmlspecialchars($base . $path) . "</loc>\n";
            $xml .= '    <lastmod>' . date('Y-m-d') . "</lastmod>\n";
            $xml .= '    <changefreq>' . $meta['changefreq'] . "</changefreq>\n";
            $xml .= '    <priority>' . $meta['priority'] . "</priority>\n";
            $xml .= "  </url>\n";
        }
        $xml .= '</urlset>';

        return response($xml, 200, ['Content-Type' => 'application/xml']);
    }

    public function robots()
    {
        $cfg = config('muratina');
        $base = rtrim($cfg['seo']['site_url'], '/');
        $body  = "User-agent: *\n";
        $body .= "Allow: /\n";
        $body .= "Sitemap: {$base}/sitemap.xml\n";
        return response($body, 200, ['Content-Type' => 'text/plain']);
    }
}