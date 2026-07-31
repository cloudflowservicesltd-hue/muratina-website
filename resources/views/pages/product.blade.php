@extends('layouts.app')

@section('content')
    @php
        $cfg  = config('muratina');
        if (!$product) {
            abort(404);
        }

        // Get other products for "you might also like" section
        $others = \App\Models\Product::where('id', '!=', $product->id)->take(3)->get();

        $wa  = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
        $msg = "Hi, I'd like to order: {$product->name} ({$product->size}) — {$product->currency} " . number_format((float) $product->price);
        $waLink = "https://wa.me/{$wa}?text=" . urlencode($msg);
    @endphp

    <section class="container-narrow py-10">
        {{-- Breadcrumb --}}
        <nav class="text-sm text-muratina-700 mb-6" aria-label="Breadcrumb">
            <a href="{{ route('home') }}" class="hover:underline">Home</a>
            <i class="bx bx-chevron-right align-middle"></i>
            <a href="{{ route('shop') }}" class="hover:underline">Shop</a>
            <i class="bx bx-chevron-right align-middle"></i>
            <span class="text-muratina-900">{{ $product->name }}</span>
        </nav>

        <div class="grid gap-10 md:grid-cols-2">
            <div class="rounded-2xl overflow-hidden bg-white shadow-sm">
                <img src="{{ $product->imageUrl() }}" alt="{{ $product->name }} bottle" class="w-full h-full object-cover aspect-square" />
            </div>

            <div class="flex flex-col">
                @if(!empty($product->badge))
                    <span class="pill self-start mb-3">{{ $product->badge }}</span>
                @endif
                <h1 class="font-display text-4xl md:text-5xl">{{ $product->name }}</h1>
                <p class="heading-script text-xl italic mt-1">{{ $product->tagline }}</p>

                <div class="flex items-center gap-3 mt-5">
                    <span class="text-3xl font-semibold text-muratina-900">{{ $product->currency }} {{ number_format($product->price) }}</span>
                    <span class="pill">{{ $product->size }}</span>
                    <span class="pill">{{ $product->abv }}</span>
                </div>

                <p class="mt-6 text-muratina-800/80 leading-relaxed">{{ $product->description }}</p>

                <div class="mt-4 flex items-center gap-2 text-sm">
                    <i class="bx bx-check-circle text-leaf-400"></i>
                    <span>{{ $product->stock }}</span>
                </div>

                <div class="mt-8 flex flex-col sm:flex-row gap-3">
                    <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-whatsapp flex-1">
                        <i class="bx bxl-whatsapp text-xl"></i>
                        <span>Order on WhatsApp</span>
                    </a>
                    <a href="{{ route('contact') }}" class="btn-outline">Ask a question</a>
                </div>

                <ul class="mt-8 grid gap-3 text-sm">
                    <li class="flex items-start gap-2"><i class="bx bx-cyclone text-muratina-700 text-lg"></i><span>Delivered on Saturday or Sunday.</span></li>
                    <li class="flex items-start gap-2"><i class="bx bx-map text-muratina-700 text-lg"></i><span>All Nairobi estates covered.</span></li>
                    <li class="flex items-start gap-2"><i class="bx bx-credit-card text-muratina-700 text-lg"></i><span>Pay on delivery — cash or M-Pesa.</span></li>
                </ul>
            </div>
        </div>
    </section>

    @if($others->count() > 0)
    <section class="container-narrow py-12">
        <h2 class="font-display text-2xl md:text-3xl mb-6">You might also like</h2>
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach($others as $p)
                @php
                    $wa2 = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
                    $msg2 = "Hi, I'd like to order: {{$p->name}} ({{$p->size}}) — {{$p->currency}} " . number_format((float)$p->price);
                    $waLink2 = "https://wa.me/" . $wa2 . "?text=" . urlencode($msg2);
                @endphp
                <article class="card overflow-hidden flex flex-col">
                    <div class="relative h-44 overflow-hidden">
                        <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }}" loading="lazy" class="w-full h-full object-cover" />
                    </div>
                    <div class="p-5 flex flex-col flex-1">
                        <h3 class="font-display text-lg">{{ $p->name }}</h3>
                        <p class="heading-script text-base italic mb-2">{{ $p->tagline }}</p>
                        <p class="text-sm text-muratina-800/80 flex-1">{{ Str::limit($p->description, 100) }}</p>
                        <div class="mt-3 flex items-center justify-between">
                            <span class="font-semibold">{{ $p->currency }} {{ number_format($p->price) }}</span>
                            <a href="{{ route('product.show', ['slug' => $p->slug]) }}" class="text-sm text-muratina-700 hover:text-muratina-900">View <i class="bx bx-right-arrow-alt align-middle"></i></a>
                        </div>
                        <a href="{{ $waLink2 }}" target="_blank" rel="noopener" class="btn-whatsapp mt-3 w-full text-sm py-2.5">
                            <i class="bx bxl-whatsapp text-lg"></i>
                            <span>Order on WhatsApp</span>
                        </a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
    @endif

@endsection