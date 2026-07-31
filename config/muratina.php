<?php

/**
 * Brand & business configuration for Muratina Online Store.
 *
 * Admin: edit these values to swap placeholder content throughout the site.
 */

return [
    'brand' => [
        'name'        => env('MURATINA_BRAND_NAME', 'Muratina Online Store'),
        'tagline'     => env('MURATINA_TAGLINE', 'Authentic Kikuyu brew, delivered across Nairobi'),
        'short'       => env('MURATINA_BRAND_SHORT', 'Muratina'),
        'established' => env('MURATINA_ESTABLISHED', 'Est. 2024'),
    ],

    'contact' => [
        'whatsapp'         => env('MURATINA_WHATSAPP', '+254700000000'),
        'whatsapp_display' => env('MURATINA_WHATSAPP_DISPLAY', '+254 700 000 000'),
        'phone'            => env('MURATINA_PHONE', '+254700000000'),
        'email'            => env('MURATINA_EMAIL', 'orders@muratina.co.ke'),
        'address'          => env('MURATINA_ADDRESS', 'Nairobi, Kenya'),
    ],

    'hours' => [
        'orders' => [
            'days'        => 'Monday – Friday',
            'hours'       => '8:00 AM – 6:00 PM',
            'description' => 'Place your order any day Mon–Fri via WhatsApp.',
        ],
        'delivery' => [
            'days'        => 'Saturday – Sunday',
            'description' => 'All orders are delivered on Saturday or Sunday.',
        ],
        'cutoff' => [
            'day'  => 'Friday',
            'time' => '2:00 PM',
            'note' => 'Orders after Friday 2:00 PM are delivered the following weekend.',
        ],
    ],

    'social' => [
        'instagram' => env('MURATINA_INSTAGRAM', 'https://instagram.com/muratina'),
        'facebook'  => env('MURATINA_FACEBOOK', 'https://facebook.com/muratina'),
        'tiktok'    => env('MURATINA_TIKTOK', null),
    ],

    'delivery' => [
        'zones' => [
            'zone_a' => [
                'name'    => 'Zone A — Central Nairobi',
                'fee'     => 'KSh 200',
                'free_at' => 'KSh 3,000',
                'areas'   => [
                    'Westlands', 'Parklands', 'Kileleshwa', 'Lavington',
                    'Kilimani', 'Ngong Road', 'Adams Arcade', 'Karen',
                    'Langata', 'South C', 'South B', 'Industrial Area',
                ],
            ],
            'zone_b' => [
                'name'    => 'Zone B — Outer Nairobi',
                'fee'     => 'KSh 350',
                'free_at' => 'KSh 5,000',
                'areas'   => [
                    'Kasarani', 'Roysambu', 'Ruaraka', 'Kahawa',
                    'Thika Road', 'Githurai', 'Kikuyu', 'Limuru Road',
                    'Ngong', 'Athi River', 'Kitengela', 'Rongai',
                ],
            ],
            'zone_c' => [
                'name'    => 'Zone C — Extended Nairobi',
                'fee'     => 'KSh 500',
                'free_at' => 'KSh 8,000',
                'areas'   => [
                    'Kiambu', 'Thika', 'Machakos', 'Syokimau',
                    'Mlolongo', 'Athi River', 'Ruiru', 'Juja',
                ],
            ],
        ],
        'policy_url' => '/delivery',
    ],

    'products' => [
        [
            'slug'        => 'muratina-classic-750ml',
            'name'        => 'Muratina Classic',
            'size'        => '750 ml',
            'price'       => 1500,
            'currency'    => 'KSh',
            'tagline'     => 'Our flagship traditional Kikuyu brew',
            'description' => 'Slow-fermented using traditional muratina gourds, sourced from partnered village producers in Murang\'a. Smooth, lightly sweet, and naturally effervescent.',
            'image'       => 'https://images.unsplash.com/photo-1568213816046-0ee1c42bd559?w=800&q=80&auto=format&fit=crop',
            'badge'       => 'Best Seller',
            'stock'       => 'In Stock',
            'abv'         => '5% ABV',
        ],
        [
            'slug'        => 'muratina-premium-1l',
            'name'        => 'Muratina Premium',
            'size'        => '1 Litre',
            'price'       => 2200,
            'currency'    => 'KSh',
            'tagline'     => 'Aged longer for deeper flavour',
            'description' => 'Same classic muratina, aged an extra 2 weeks in sealed calabash. Richer profile, fuller body — a favourite for ceremonies and gatherings.',
            'image'       => 'https://images.unsplash.com/photo-1602081115068-1d2c8d3b3d3b?w=800&q=80&auto=format&fit=crop',
            'badge'       => 'Premium',
            'stock'       => 'In Stock',
            'abv'         => '6% ABV',
        ],
        [
            'slug'        => 'muratina-ceremony-pack',
            'name'        => 'Muratina Ceremony Pack',
            'size'        => '4 × 750 ml',
            'price'       => 5500,
            'currency'    => 'KSh',
            'tagline'     => 'For weddings, dowry & cultural events',
            'description' => 'Four bottles of Classic muratina, gift-wrapped in traditional kiondo cloth. Perfect for weddings, dowry ceremonies (ruracio), and cultural celebrations.',
            'image'       => 'https://images.unsplash.com/photo-1551024709-8f23befc6f87?w=800&q=80&auto=format&fit=crop',
            'badge'       => 'Limited',
            'stock'       => 'Pre-order',
            'abv'         => '5% ABV',
        ],
    ],

    'seo' => [
        'site_url'     => env('APP_URL', 'https://muratina.co.ke'),
        'default_meta' => [
            'title'       => 'Muratina Online Store — Authentic Kikuyu Brew, Nairobi Delivery',
            'description' => 'Buy authentic muratina online in Nairobi. Traditional Kikuyu brew, weekend WhatsApp delivery across all Nairobi estates. Order Mon–Fri.',
            'keywords'    => 'muratina Kenya, buy muratina online, muratina Nairobi delivery, traditional Kikuyu brew, authentic muratina',
        ],
        'og_image'     => env('MURATINA_OG_IMAGE', '/images/og-cover.jpg'),
    ],
];
