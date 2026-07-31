@php
    $cfg = config('muratina');
    $wa  = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
    $waLink = "https://wa.me/{$wa}?text=" . urlencode("Hi, I'd like to place a muratina order.");
@endphp
@extends('layouts.app')
@section('content')

    <section class="container-narrow pt-16 pb-10 text-center">
        <p class="heading-script text-lg">Get In Touch</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">Order on WhatsApp</h1>
        <p class="mt-4 text-muratina-800/80 max-w-2xl mx-auto">
            The fastest way to order is WhatsApp. We typically reply in under 30 minutes during order hours (Mon–Fri, 8 AM – 6 PM).
        </p>
    </section>

    <section class="container-narrow pb-20 grid gap-10 md:grid-cols-2 items-start">
        {{-- Big WhatsApp CTA --}}
        <div class="bg-muratina-700 text-white rounded-2xl p-8 md:p-12 text-center shadow-xl">
            <i class="bx bxl-whatsapp text-6xl"></i>
            <h2 class="font-display text-3xl md:text-4xl mt-4">Tap to order</h2>
            <p class="text-muratina-200 mt-3 max-w-md mx-auto">
                Click the button below — it opens WhatsApp with a pre-filled message so we can confirm your order quickly.
            </p>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="inline-flex items-center justify-center gap-2 px-7 py-4 rounded-full font-semibold text-white shadow-lg transition mt-7"
               style="background-color:#25D366">
                <i class="bx bxl-whatsapp text-2xl"></i>
                <span>{{ $cfg['contact']['whatsapp_display'] }}</span>
            </a>

            <div class="grid grid-cols-3 gap-3 mt-8 text-xs">
                <div class="bg-muratina-800 rounded-xl p-3">
                    <p class="heading-script !text-muratina-200">Reply time</p>
                    <p class="text-white mt-1 font-medium">< 30 min</p>
                </div>
                <div class="bg-muratina-800 rounded-xl p-3">
                    <p class="heading-script !text-muratina-200">Orders</p>
                    <p class="text-white mt-1 font-medium">Mon–Fri</p>
                </div>
                <div class="bg-muratina-800 rounded-xl p-3">
                    <p class="heading-script !text-muratina-200">Delivery</p>
                    <p class="text-white mt-1 font-medium">Sat–Sun</p>
                </div>
            </div>
        </div>

        {{-- Other contact methods --}}
        <div class="space-y-4">
            <div class="card p-6">
                <div class="flex items-start gap-4">
                    <i class="bx bx-envelope text-3xl text-muratina-700"></i>
                    <div>
                        <h4 class="font-display text-xl">Email</h4>
                        <a href="mailto:{{ $cfg['contact']['email'] }}" class="text-muratina-700 hover:text-muratina-900">{{ $cfg['contact']['email'] }}</a>
                        <p class="text-xs text-muratina-600 mt-1">For trade, press or bulk enquiries.</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <div class="flex items-start gap-4">
                    <i class="bx bx-map text-3xl text-muratina-700"></i>
                    <div>
                        <h4 class="font-display text-xl">Location</h4>
                        <p>{{ $cfg['contact']['address'] }}</p>
                        <p class="text-xs text-muratina-600 mt-1">Pickup available in Westlands (Sat 11 AM – 2 PM).</p>
                    </div>
                </div>
            </div>

            <div class="card p-6">
                <div class="flex items-start gap-4">
                    <i class="bx bx-shield-quarter text-3xl text-muratina-700"></i>
                    <div>
                        <h4 class="font-display text-xl">Drink responsibly</h4>
                        <p class="text-sm text-muratina-800/80">
                            This is an 18+ business. We verify age at every point of sale and reserve the right to refuse delivery to anyone who cannot verify.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
