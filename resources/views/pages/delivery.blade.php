@php
    $cfg  = config('muratina');
    $wa   = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
    $waLink = "https://wa.me/{$wa}?text=" . urlencode("Hi, I'd like to confirm delivery to my area.");
@endphp
@extends('layouts.app')
@section('content')

    <section class="container-narrow pt-16 pb-6 text-center">
        <p class="heading-script text-lg">Delivery & Areas</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">We deliver across Nairobi</h1>
        <p class="mt-4 text-muratina-800/80 max-w-2xl mx-auto">
            Place your order any day Mon–Fri via WhatsApp. All orders are delivered on Saturday or Sunday.
        </p>
    </section>

    {{-- Schedule --}}
    <section class="container-narrow pb-10 grid gap-4 md:grid-cols-3">
        <div class="card p-6 text-center">
            <i class="bx bx-cart-alt text-3xl text-muratina-700"></i>
            <h3 class="font-display text-xl mt-3">Order Days</h3>
            <p class="text-sm text-muratina-800/80 mt-1">{{ $cfg['hours']['orders']['days'] }}</p>
            <p class="text-xs text-muratina-600 mt-1">{{ $cfg['hours']['orders']['hours'] }}</p>
        </div>
        <div class="card p-6 text-center">
            <i class="bx bx-cyclone text-3xl text-muratina-700"></i>
            <h3 class="font-display text-xl mt-3">Delivery Days</h3>
            <p class="text-sm text-muratina-800/80 mt-1">{{ $cfg['hours']['delivery']['days'] }}</p>
            <p class="text-xs text-muratina-600 mt-1">Between 10 AM – 6 PM</p>
        </div>
        <div class="card p-6 text-center">
            <i class="bx bx-alarm text-3xl text-muratina-700"></i>
            <h3 class="font-display text-xl mt-3">Order Cutoff</h3>
            <p class="text-sm text-muratina-800/80 mt-1">{{ $cfg['hours']['cutoff']['day'] }} {{ $cfg['hours']['cutoff']['time'] }}</p>
            <p class="text-xs text-muratina-600 mt-1">{{ $cfg['hours']['cutoff']['note'] }}</p>
        </div>
    </section>

    {{-- Zones --}}
    <section class="container-narrow py-8">
        <div class="grid gap-6 md:grid-cols-3">
            @foreach($cfg['delivery']['zones'] as $key => $z)
                <div class="card p-7">
                    <span class="pill mb-2">{{ $z['name'] }}</span>
                    <h3 class="font-display text-xl mt-2">Delivery fee: {{ $z['fee'] }}</h3>
                    <p class="text-sm text-muratina-600 mt-1">Free over {{ $z['free_at'] }}</p>
                    <ul class="mt-4 text-sm text-muratina-800/80 grid grid-cols-2 gap-y-1 gap-x-2">
                        @foreach($z['areas'] as $area)
                            <li class="flex items-center gap-1">
                                <i class="bx bx-map-pin text-muratina-700 text-base"></i>
                                {{ $area }}
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endforeach
        </div>
    </section>

    {{-- Outside Nairobi --}}
    <section class="container-narrow pb-16">
        <div class="bg-muratina-100 rounded-2xl p-8 md:p-12">
            <h2 class="font-display text-2xl md:text-3xl">Outside Nairobi?</h2>
            <p class="mt-3 text-muratina-800/80 max-w-2xl">
                We currently deliver within Greater Nairobi only. If you'd like to arrange a courier pickup for outside-Nairobi areas (Mombasa, Kisumu, Eldoret, etc.), message us on WhatsApp and we'll see what's possible.
            </p>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-whatsapp mt-5 inline-flex">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Ask about your area</span>
            </a>
        </div>
    </section>

    {{-- FAQ on delivery --}}
    <section class="container-narrow pb-20">
        <h2 class="font-display text-2xl md:text-3xl mb-6 text-center">Common delivery questions</h2>
        <div class="grid gap-4 md:grid-cols-2">
            @php $faqs = [
                ['q' => 'What if I order after Friday 2 PM?', 'a' => "Your order will be delivered the following weekend — we do not run mid-week deliveries."],
                ['q' => 'Can I pick up instead of delivery?',  'a' => "Pickup is available in Westlands on Saturdays between 11 AM – 2 PM by arrangement. Message us on WhatsApp."],
                ['q' => 'How do I pay?',                     'a' => "Cash on delivery or M-Pesa to a Till number we'll share in confirmation message."],
                ['q' => 'Is the packaging discreet?',         'a' => "Yes — neutral brown packaging, no external branding."],
            ]; @endphp
            @foreach($faqs as $f)
                <div class="card p-6">
                    <h4 class="font-display text-lg">{{ $f['q'] }}</h4>
                    <p class="text-sm text-muratina-800/80 mt-2">{{ $f['a'] }}</p>
                </div>
            @endforeach
        </div>
    </section>

@endsection
