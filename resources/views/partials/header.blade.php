@php $cfg = config('muratina'); @endphp
<header class="bg-white/95 backdrop-blur-sm sticky top-0 z-40 border-b border-muratina-200 shadow-sm" x-data="{ open: false }">
    <div class="container-narrow flex items-center justify-between h-16 md:h-20">

        {{-- Logo --}}
        <a href="{{ route('home') }}" class="flex items-center gap-2 group">
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-full bg-muratina-700 text-white shadow-md group-hover:bg-muratina-800 transition">
                <i class="bx bxs-wine text-xl"></i>
            </span>
            <span class="flex flex-col leading-none">
                <span class="font-display font-bold text-lg md:text-xl text-muratina-900">{{ $cfg['brand']['short'] }}</span>
                <span class="text-[10px] uppercase tracking-widest text-muratina-600">{{ $cfg['brand']['established'] }}</span>
            </span>
        </a>

        {{-- Desktop nav --}}
        <nav class="hidden md:flex items-center gap-8 text-sm font-medium text-muratina-800">
            <a href="{{ route('home') }}"     class="hover:text-muratina-600 transition">Home</a>
            <a href="{{ route('shop') }}"     class="hover:text-muratina-600 transition">Shop</a>
            <a href="{{ route('about') }}"    class="hover:text-muratina-600 transition">About</a>
            <a href="{{ route('delivery') }}" class="hover:text-muratina-600 transition">Delivery</a>
            <a href="{{ route('blog.index') }}" class="hover:text-muratina-600 transition">Blog</a>
            <a href="{{ route('faq') }}"      class="hover:text-muratina-600 transition">FAQ</a>
            <a href="{{ route('contact') }}"  class="hover:text-muratina-600 transition">Contact</a>
        </nav>

        {{-- CTA + mobile toggle --}}
        <div class="flex items-center gap-3">
            <a href="{{ route('contact') }}" class="hidden md:inline-flex btn-whatsapp text-sm py-2 px-4">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Order on WhatsApp</span>
            </a>
            <button @click="open = !open" class="md:hidden p-2 rounded-lg text-muratina-800 hover:bg-muratina-100" aria-label="Toggle menu">
                <i class="bx text-3xl" :class="open ? 'bx-x' : 'bx-menu'"></i>
            </button>
        </div>
    </div>

    {{-- Mobile menu --}}
    <div x-show="open" x-cloak x-transition class="md:hidden border-t border-muratina-200 bg-white">
        <nav class="container-narrow py-4 flex flex-col gap-3 text-base font-medium text-muratina-800">
            <a href="{{ route('home') }}"      class="py-2 hover:text-muratina-600">Home</a>
            <a href="{{ route('shop') }}"      class="py-2 hover:text-muratina-600">Shop</a>
            <a href="{{ route('about') }}"     class="py-2 hover:text-muratina-600">About</a>
            <a href="{{ route('delivery') }}"  class="py-2 hover:text-muratina-600">Delivery</a>
            <a href="{{ route('blog.index') }}" class="py-2 hover:text-muratina-600">Blog</a>
            <a href="{{ route('faq') }}"       class="py-2 hover:text-muratina-600">FAQ</a>
            <a href="{{ route('contact') }}"   class="py-2 hover:text-muratina-600">Contact</a>
            <a href="{{ route('contact') }}" class="btn-whatsapp mt-2 w-full text-sm py-3">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Order on WhatsApp</span>
            </a>
        </nav>
    </div>
</header>
