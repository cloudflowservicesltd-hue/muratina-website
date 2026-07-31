@php
    $cfg = config('muratina');
    $wa  = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
    $waLink = "https://wa.me/{$wa}?text=" . urlencode("Hi, I'd like to place a muratina order.");
@endphp
<footer class="bg-muratina-900 text-muratina-100 mt-24">
    <div class="container-narrow py-14 grid gap-10 md:grid-cols-4">

        <div class="md:col-span-2">
            <div class="flex items-center gap-2 mb-4">
                <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-muratina-700 text-white">
                    <i class="bx bxs-wine text-xl"></i>
                </span>
                <span class="font-display font-bold text-xl text-white">{{ $cfg['brand']['short'] }}</span>
            </div>
            <p class="text-sm text-muratina-200 max-w-md leading-relaxed">{{ $cfg['brand']['tagline'] }}. Sourced from partnered village producers in Murang'a and delivered across Nairobi every weekend.</p>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-whatsapp mt-6 text-sm py-2.5 px-4">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Chat on WhatsApp</span>
            </a>
        </div>

        <div>
            <h4 class="font-display text-white text-base mb-4">Explore</h4>
            <ul class="space-y-2 text-sm">
                <li><a href="{{ route('home') }}"      class="hover:text-white transition">Home</a></li>
                <li><a href="{{ route('shop') }}"      class="hover:text-white transition">Shop</a></li>
                <li><a href="{{ route('about') }}"     class="hover:text-white transition">About Us</a></li>
                <li><a href="{{ route('delivery') }}"  class="hover:text-white transition">Delivery</a></li>
                <li><a href="{{ route('blog.index') }}" class="hover:text-white transition">Blog</a></li>
                <li><a href="{{ route('faq') }}"       class="hover:text-white transition">FAQ</a></li>
                <li><a href="{{ route('contact') }}"   class="hover:text-white transition">Contact</a></li>
            </ul>
        </div>

        <div>
            <h4 class="font-display text-white text-base mb-4">Contact</h4>
            <ul class="space-y-3 text-sm">
                <li class="flex items-start gap-2">
                    <i class="bx bxl-whatsapp text-lebron" style="color:#25D366"></i>
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="hover:text-white transition">{{ $cfg['contact']['whatsapp_display'] }}</a>
                </li>
                <li class="flex items-start gap-2">
                    <i class="bx bx-envelope text-base"></i>
                    <a href="mailto:{{ $cfg['contact']['email'] }}" class="hover:text-white transition">{{ $cfg['contact']['email'] }}</a>
                </li>
                <li class="flex items-start gap-2">
                    <i class="bx bx-map text-base"></i>
                    <span>{{ $cfg['contact']['address'] }}</span>
                </li>
                <li class="flex items-start gap-2">
                    <i class="bx bx-time-five text-base"></i>
                    <span>Orders Mon–Fri · Delivery Sat–Sun</span>
                </li>
            </ul>
            <div class="mt-4 flex items-center gap-3">
                @if($cfg['social']['instagram'])
                    <a href="{{ $cfg['social']['instagram'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-muratina-800 hover:bg-muratina-700 flex items-center justify-center transition"><i class="bx bxl-instagram text-lg text-white"></i></a>
                @endif
                @if($cfg['social']['facebook'])
                    <a href="{{ $cfg['social']['facebook'] }}" target="_blank" rel="noopener" class="w-9 h-9 rounded-full bg-muratina-800 hover:bg-muratina-700 flex items-center justify-center transition"><i class="bx bxl-facebook text-lg text-white"></i></a>
                @endif
            </div>
        </div>
    </div>

    <div class="border-t border-muratina-800">
        <div class="container-narrow py-5 flex flex-col md:flex-row gap-3 items-center justify-between text-xs text-muratina-300">
            <p>© {{ date('Y') }} {{ $cfg['brand']['name'] }}. All rights reserved.</p>
            <p class="flex items-center gap-1">
                <i class="bx bx-shield-quarter text-base"></i>
                Please drink responsibly. Not for sale to persons under 18.
            </p>
        </div>
    </div>
</footer>
