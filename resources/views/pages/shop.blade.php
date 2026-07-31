@extends('layouts.app')
@section('content')

    <section class="container-narrow pt-16 pb-6 text-center">
        <p class="heading-script text-lg">Our Collection</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">Shop</h1>
        <p class="mt-4 text-muratina-800/80 max-w-2xl mx-auto">
            Order any of these via WhatsApp. Pick your favourite — or grab the ceremony pack for your next big occasion.
        </p>
    </section>

    <section class="container-narrow py-10">
        @include('partials.products-grid', ['products' => $products])
    </section>

    <section class="container-narrow pb-20">
        <div class="bg-muratina-100 rounded-2xl p-8 md:p-12 text-center">
            <i class="bx bx-cyclone text-4xl text-muratina-700"></i>
            <h2 class="font-display text-2xl md:text-3xl mt-3">How delivery works</h2>
            <p class="mt-3 text-muratina-800/80 max-w-xl mx-auto">
                Place your order any day Mon–Fri via WhatsApp. All orders are delivered on Saturday or Sunday. <a href="{{ route('delivery') }}" class="underline font-medium">See delivery zones</a>.
            </p>
        </div>
    </section>

@endsection