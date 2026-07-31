@extends('layouts.app')

@section('content')

    {{-- HERO --}}
    @php
    $heroTitle  = $hero['title'] ?? 'Welcome to Muratina';
    $heroSubtitle = $hero['subtitle'] ?? 'Authentic Kikuyu Brew in Nairobi';
    $heroImage  = $hero['image'] ?? 'images/products/welcome.jpg';
    $buttonText = $hero['button_text'] ?? 'Shop Now';
    $buttonUrl  = $hero['button_url'] ?? route('shop');
    @endphp

    <section class="relative overflow-hidden hero-overlay african-pattern">
        <div class="absolute inset-0 -z-10">
            <img src="{{ asset($heroImage) }}" alt="Traditional muratina brewing in a calabash"
                 class="w-full h-full object-cover opacity-60">
        </div>

        <div class="container-narrow py-20 md:py-28 lg:py-36 text-white relative">
            <span class="pill bg-muratina-700/30 text-white border border-white/20">Authentic Kikuyu Brew</span>
            <h1 class="font-display font-bold text-4xl md:text-6xl lg:text-7xl mt-5 leading-tight max-w-3xl">
                {{ $heroTitle }},<br/>
                <span class="heading-script !text-muratina-200">{{ $heroSubtitle }}</span>
            </h1>
            <p class="mt-6 text-lg md:text-xl text-muratina-100 max-w-2xl leading-relaxed">
                Slow-fermented in calabash gourds by village producers in Murang'a, then bottled and delivered across Nairobi every weekend — order on WhatsApp, drink in tradition.
            </p>

            <div class="mt-8 flex flex-col sm:flex-row gap-3">
                <a href="{{ $buttonUrl }}" class="btn-whatsapp text-base">
                    <i class="bx bxl-whatsapp text-xl"></i>
                    <span>{{ $buttonText }}</span>
                </a>
                <a href="#story" class="inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full font-semibold border-2 border-white/80 text-white hover:bg-white hover:text-muratina-900 transition">
                    <i class="bx bx-down-arrow-circle text-xl"></i> Our story
                </a>
            </div>

            {{-- Trust strip --}}
            <div class="mt-12 grid grid-cols-2 md:grid-cols-4 gap-6 max-w-3xl">
                @php $trust = [
                    ['icon' => 'bx-leaf',           'label' => 'Naturally fermented'],
                    ['icon' => 'bx-shield-quarter', 'label' => '18+ responsibility'],
                    ['icon' => 'bx-cyclone',        'label' => 'Weekend delivery'],
                    ['icon' => 'bxs-wine',          'label' => 'Authentic recipe'],
                ]; @endphp
                @foreach($trust as $t)
                    <div class="flex items-center gap-3">
                        <i class="bx {{ $t['icon'] }} text-2xl text-muratina-200"></i>
                        <span class="text-sm">{{ $t['label'] }}</span>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- DELIVERY SCHEDULE BANNER --}}
    <section class="bg-muratina-700 text-muratina-50">
        <div class="container-narrow py-6 flex flex-col md:flex-row items-center justify-between gap-4 text-center md:text-left">
            <div class="flex items-center gap-3">
                <i class="bx bx-calendar-alt text-3xl text-muratina-200"></i>
                <p class="text-base md:text-lg">
                    <span class="font-semibold">Place your order any day Mon–Fri via WhatsApp.</span>
                    <span class="text-muratina-200">All orders are delivered on Saturday or Sunday.</span>
                </p>
            </div>
            <a href="{{ route('delivery') }}" class="inline-flex items-center gap-2 px-5 py-2 rounded-full text-sm font-semibold bg-white text-muratina-800 hover:bg-muratina-100 transition">
                See delivery areas <i class="bx bx-right-arrow-alt"></i>
            </a>
        </div>
    </section>

    {{-- FEATURED PRODUCTS --}}
    <section class="container-narrow py-20">
        <div class="text-center mb-12">
            <p class="heading-script text-lg">Our bottles</p>
            <h2 class="font-display text-3xl md:text-5xl mt-2">Pick your muratina</h2>
            <p class="text-muratina-800/80 mt-3 max-w-2xl mx-auto">
                Three formats — classic, premium, and our ceremony pack. All authentic, all small-batch.
            </p>
        </div>

        @include('partials.products-grid', ['products' => $featured])

        <div class="text-center mt-10">
            <a href="{{ route('shop') }}" class="btn-outline">
                See all products <i class="bx bx-right-arrow-alt"></i>
            </a>
        </div>
    </section>

    {{-- STORY --}}
    <section id="story" class="bg-muratina-100 african-pattern">
        <div class="container-narrow py-20 grid gap-12 md:grid-cols-2 items-center">
            <div class="relative rounded-2xl overflow-hidden shadow-xl aspect-[4/5]">
                <img src="https://images.unsplash.com/photo-1602081115068-1d2c8d3b3d3b?w=1000&q=80&auto=format&fit=crop"
                     alt="A calabash used to ferment traditional muratina"
                     class="w-full h-full object-cover">
                <div class="absolute inset-x-0 bottom-0 p-5 bg-gradient-to-t from-muratina-900/80 to-transparent text-white">
                    <p class="heading-script !text-muratina-200 italic">Hand-made · Small batch</p>
                </div>
            </div>

            <div>
                <p class="heading-script text-lg">Our story</p>
                <h2 class="font-display text-4xl md:text-5xl mt-2 leading-tight">From a Kikuyu village tradition to your weekend table.</h2>
                <p class="mt-6 text-muratina-800/80 leading-relaxed">
                    Muratina is more than a drink — it's a ceremony. Made from honey, water, and a special herbal mix called <em>miti</em>, then fermented inside a dried calabash gourd for two to three weeks, it carries the rhythm of the highlands.
                </p>
                <p class="mt-4 text-muratina-800/80 leading-relaxed">
                    We partner with a small network of women-led producer groups across Murang'a, paying a fair share of the bottle price back to the village. Every bottle you order keeps that tradition alive.
                </p>

                <div class="grid grid-cols-2 gap-4 mt-8">
                    <div class="card p-5">
                        <i class="bx bx-group text-3xl text-muratina-700"></i>
                        <p class="font-display text-2xl mt-2">12+</p>
                        <p class="text-sm text-muratina-600">Partner producer groups</p>
                    </div>
                    <div class="card p-5">
                        <i class="bx bx-package text-3xl text-muratina-700"></i>
                        <p class="font-display text-2xl mt-2">100%</p>
                        <p class="text-sm text-muratina-600">Small-batch fermented</p>
                    </div>
                </div>

                <a href="{{ route('about') }}" class="inline-flex items-center gap-2 mt-8 font-semibold text-muratina-800 hover:text-muratina-600">
                    Read more about us <i class="bx bx-right-arrow-alt"></i>
                </a>
            </div>
        </div>
    </section>

    {{-- HOW IT WORKS --}}
    <section class="container-narrow py-20">
        <div class="text-center mb-12">
            <p class="heading-script text-lg">Easy as 1-2-3</p>
            <h2 class="font-display text-3xl md:text-5xl mt-2">How to order</h2>
        </div>

        <div class="grid gap-6 md:grid-cols-3">
            @php $steps = [
                ['icon' => 'bx-list-ul',  'title' => '1. Browse',  'body' => "Pick a bottle size or pack that fits your occasion."],
                ['icon' => 'bxl-whatsapp', 'title' => '2. Message',  'body' => "Tap any \"Order on WhatsApp\" button — your order pops straight into our chat."],
                ['icon' => 'bx-cyclone',  'title' => '3. Get it',   'body' => "Pay on delivery, weekend. Saturday or Sunday, anywhere in Nairobi."],
            ]; @endphp
            @foreach($steps as $s)
                <div class="card p-8 text-center">
                    <div class="inline-flex items-center justify-center w-14 h-14 rounded-full bg-muratina-100 text-muratina-700 mb-4">
                        <i class="bx {{ $s['icon'] }} text-3xl"></i>
                    </div>
                    <h3 class="font-display text-xl">{{ $s['title'] }}</h3>
                    <p class="mt-2 text-sm text-muratina-800/80">{{ $s['body'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

    {{-- VIDEO TESTIMONIALS --}}
    <section class="bg-muratina-900 text-white african-pattern">
        <div class="container-narrow py-20">
            <div class="text-center mb-12">
                <p class="heading-script text-lg !text-muratina-200">What customers say</p>
                <h2 class="font-display text-3xl md:text-5xl mt-2">Hear it from Nairobians</h2>
                <p class="text-muratina-200 mt-3 max-w-2xl mx-auto">
                    Real people, real pours. Tap a video to play.
                </p>
            </div>

            @include('partials.testimonials-videos', ['testimonials' => $testimonials])
        </div>
    </section>

    {{-- FINAL CTA --}}
    <section class="bg-muratina-900 text-white african-pattern">
        <div class="container-narrow py-16 text-center">
            <h2 class="font-display text-3xl md:text-5xl">Ready to taste tradition?</h2>
            <p class="mt-3 text-muratina-200 max-w-xl mx-auto">Send us a WhatsApp message — we'll confirm your order and schedule a weekend delivery anywhere in Nairobi.</p>
            <a href="{{ route('contact') }}" class="btn-whatsapp mt-8 inline-flex text-base">
                <i class="bx bxl-whatsapp text-xl"></i>
                <span>Order on WhatsApp</span>
            </a>
        </div>
    </section>

@endsection