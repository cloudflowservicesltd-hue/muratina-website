@php
    use Illuminate\Support\Str;
    $cfg    = config('muratina');
    $meta   = $cfg['seo'];
    $title  = $__title  ?? $meta['default_meta']['title'];
    $desc   = $__description ?? $meta['default_meta']['description'];
    $keys   = $__keywords ?? $meta['default_meta']['keywords'];
    $url    = url()->current();
    $ogImg  = $meta['site_url'] . $meta['og_image'];
@endphp
<meta charset="utf-8">
<meta http-equiv="X-UA-Compatible" content="IE=edge">
<meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
<meta name="theme-color" content="#5b431c">
<title>{{ $title }}</title>
<meta name="description" content="{{ Str::limit($desc, 155, '') }}">
<meta name="keywords" content="{{ $keys }}">
<meta name="author" content="{{ $cfg['brand']['name'] }}">
<meta name="robots" content="index, follow, max-snippet:-1, max-image-preview:large">

<link rel="canonical" href="{{ $url }}">

{{-- Open Graph --}}
<meta property="og:type" content="website">
<meta property="og:site_name" content="{{ $cfg['brand']['name'] }}">
<meta property="og:title" content="{{ $title }}">
<meta property="og:description" content="{{ Str::limit($desc, 155, '') }}">
<meta property="og:url" content="{{ $url }}">
<meta property="og:image" content="{{ $ogImg }}">
<meta property="og:locale" content="en_KE">

{{-- Twitter --}}
<meta name="twitter:card" content="summary_large_image">
<meta name="twitter:title" content="{{ $title }}">
<meta name="twitter:description" content="{{ Str::limit($desc, 155, '') }}">
<meta name="twitter:image" content="{{ $ogImg }}">

{{-- Google Fonts (Bunny mirror used by Vite plugin, this is the SEO/consent fallback) --}}
<link rel="preconnect" href="https://fonts.googleapis.com">
<link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
<link href="https://fonts.googleapis.com/css2?family=Playfair+Display:wght@400;600;700;800&family=Inter:wght@300;400;500;600;700&family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;1,400;1,500;1,600&display=swap" rel="stylesheet">

{{-- Icon library: Boxicons (free, MIT, featherweight) --}}
<link href="https://unpkg.com/boxicons@2.1.4/css/boxicons.min.css" rel="stylesheet">

@stack('head')

@php
    $ld = [
        '@context' => 'https://schema.org',
        '@type'    => 'LocalBusiness',
        'name'     => $cfg['brand']['name'],
        'description' => $meta['default_meta']['description'],
        'url'      => $meta['site_url'],
        'telephone'=> $cfg['contact']['phone'],
        'email'    => $cfg['contact']['email'],
        'address'  => [
            '@type'      => 'PostalAddress',
            'addressLocality' => 'Nairobi',
            'addressCountry'  => 'KE',
        ],
        'areaServed' => 'Nairobi, Kenya',
        'priceRange' => 'KSh 1,500 – KSh 5,500',
    ];
@endphp
<script type="application/ld+json">{!! json_encode($ld, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE) !!}</script>
