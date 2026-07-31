@php
    $cfg = config('muratina');
    $wa  = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
    $waLink = "https://wa.me/{$wa}?text=" . urlencode("Hi, I'd like to place a muratina order.");
@endphp
<a href="{{ $waLink }}" target="_blank" rel="noopener"
   class="fixed bottom-5 right-5 z-50 inline-flex items-center justify-center w-14 h-14 rounded-full shadow-2xl transition-transform hover:scale-110"
   style="background-color:#25D366"
   aria-label="Order on WhatsApp">
    <i class="bx bxl-whatsapp text-3xl text-white"></i>
    <span class="sr-only">WhatsApp</span>
</a>
