@extends('layouts.app')
@section('content')

    @php
    $aboutTitle  = $about['title'] ?? 'About Us';
    $aboutMission = $about['mission'] ?? 'Make authentic muratina accessible to every Nairobi household — without losing the cultural soul of the brew.';
    $aboutVision  = $about['vision'] ?? 'A future where Kikuyu heritage brews travel the world, sourced directly from the villages that invented them.';
    $aboutStory   = $about['story'] ?? 'Handcrafted traditional Kikuyu brew in calabash gourds.';
    $aboutHeadline = $about['headline'] ?? 'A bridge between Kenya\'s highland villages and your door.';
    @endphp

    <section class="container-narrow pt-16 pb-10 text-center">
        <p class="heading-script text-lg">{{ $aboutTitle }}</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">{{ $aboutTitle }}</h1>
    </section>

    <section class="container-narrow pb-16 grid gap-10 md:grid-cols-5 items-start">
        <div class="md:col-span-3">
            <h2 class="font-display text-3xl md:text-4xl">{{ $aboutHeadline }}</h2>
            <p class="mt-5 text-muratina-800/80 leading-relaxed">
                {{ $aboutStory }}
            </p>

            <h3 class="font-display text-2xl mt-10">What we believe</h3>
            <ul class="mt-4 space-y-3 text-muratina-800/80">
                <li class="flex items-start gap-3"><i class="bx bx-check-circle text-leaf-400 text-xl"></i><span>Authenticity over scale — we will never sell anything that has not been fermented the traditional way.</span></li>
                <li class="flex items-start gap-3"><i class="bx bx-check-circle text-leaf-400 text-xl"></i><span>Fair trade with our producers, transparent pricing for our customers.</span></li>
                <li class="flex items-start gap-3"><i class="bx bx-check-circle text-leaf-400 text-xl"></i><span>Drink responsibly. We're an 18+ business and we mean it.</span></li>
            </ul>
        </div>

        <aside class="md:col-span-2 space-y-4">
            <div class="card p-6">
                <i class="bx bx-target-lock text-3xl text-muratina-700"></i>
                <h4 class="font-display text-xl mt-2">Mission</h4>
                <p class="text-muratina-800/80 text-sm mt-2">{{ $aboutMission }}</p>
            </div>
            <div class="card p-6">
                <i class="bx bx-show-alt text-3xl text-muratina-700"></i>
                <h4 class="font-display text-xl mt-2">Vision</h4>
                <p class="text-muratina-800/80 text-sm mt-2">{{ $aboutVision }}</p>
            </div>
            <div class="card p-6">
                <i class="bx bx-group text-3xl text-muratina-700"></i>
                <h4 class="font-display text-xl mt-2">Team</h4>
                <p class="text-muratina-800/80 text-sm mt-2">A small Nairobi-based team working hand-in-hand with producer cooperatives across Central Kenya.</p>
            </div>
        </aside>
    </section>

    <section class="bg-muratina-100 african-pattern">
        <div class="container-narrow py-14 text-center">
            <h2 class="font-display text-3xl md:text-4xl">Want to taste the difference tradition makes?</h2>
            <p class="mt-3 text-muratina-800/80">Place an order any weekday. We'll have it at your door on the weekend.</p>
            <a href="{{ route('shop') }}" class="btn-primary mt-6 inline-flex">
                <i class="bx bxs-wine text-xl"></i>
                Shop now
            </a>
        </div>
    </section>

@endsection