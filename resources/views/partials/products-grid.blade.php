@props(['limit' => null, 'products' => null])
<?php
    $cfg = config('muratina');

    // If products are not passed as a prop, fetch from database
    if ($products === null) {
        $products = \App\Models\Product::ordered()->get();
        if (isset($limit)) {
            $products = $products->take($limit);
        }
    } elseif (isset($limit)) {
        $products = $products->take($limit);
    }
?>

<div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
@foreach ($products as $p)
    <?php
        $wa = preg_replace('/[^0-9]/', '', $cfg['contact']['whatsapp']);
        $msg = 'Hi, I would like to order: ' . $p->name . ' (' . $p->size . ') — ' . $p->currency . ' ' . number_format((float)$p->price);
        $waLink = 'https://wa.me/' . $wa . '?text=' . urlencode($msg);
    ?>
    <article class="card overflow-hidden flex flex-col">
        <div class="relative h-56 overflow-hidden">
            <img src="{{ $p->imageUrl() }}" alt="{{ $p->name }} muratina bottle" loading="lazy" class="w-full h-full object-cover" />
            @if(!empty($p->badge))
                <span class="absolute top-3 left-3 pill">{{ $p->badge }}</span>
            @endif
        </div>
        <div class="p-5 flex flex-col flex-1">
            <div class="flex items-start justify-between gap-3 mb-1">
                <h3 class="font-display text-xl">{{ $p->name }}</h3>
                <span class="pill">{{ $p->size }}</span>
            </div>
            <p class="heading-script text-base italic mb-3">{{ $p->tagline }}</p>
            <p class="text-sm text-muratina-800/80 leading-relaxed flex-1">{{ Str::limit($p->description, 140) }}</p>
            <div class="mt-4 flex items-center justify-between">
                <span class="text-lg font-semibold text-muratina-900">{{ $p->currency }} {{ number_format($p->price) }}</span>
                <span class="text-xs text-muratina-600">{{ $p->abv }}</span>
            </div>
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="btn-whatsapp mt-4 w-full text-sm py-2.5">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Order on WhatsApp</span>
            </a>
            <a href="{{ route('product.show', ['slug' => $p->slug]) }}" class="mt-2 text-center text-sm font-medium text-muratina-700 hover:text-muratina-900 transition">
                View details <i class="bx bx-right-arrow-alt align-middle"></i>
            </a>
        </div>
    </article>
@endforeach
</div>