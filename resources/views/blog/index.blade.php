@extends('layouts.app')
@section('content')

    <section class="container-narrow pt-16 pb-10 text-center">
        <p class="heading-script text-lg">Read & Learn</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">Blog & Guides</h1>
        <p class="mt-4 text-muratina-800/80 max-w-2xl mx-auto">
            The culture behind the brew, plus useful guides for ordering, storing, and serving muratina.
        </p>
    </section>

    <section class="container-narrow pb-20 grid gap-6 md:grid-cols-2 lg:grid-cols-3">
        @foreach($posts as $post)
            <article class="card overflow-hidden flex flex-col">
                <div class="aspect-[16/10] overflow-hidden">
                    <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" loading="lazy" class="w-full h-full object-cover" />
                </div>
                <div class="p-6 flex flex-col flex-1">
                    <span class="text-xs uppercase tracking-widest text-muratina-600">{{ $post->category }}</span>
                    <h2 class="font-display text-2xl mt-2 leading-tight">
                        <a href="{{ route('blog.show', ['slug' => $post->slug]) }}" class="hover:text-muratina-700 transition">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-3 text-sm text-muratina-800/80 flex-1">{{ $post->excerpt }}</p>
                    <div class="mt-4 flex items-center justify-between text-xs text-muratina-600">
                        <span>{{ $post->reading_time }} min read</span>
                        <span>{{ \Carbon\Carbon::parse($post->published_at)->format('M d, Y') }}</span>
                    </div>
                </div>
            </article>
        @endforeach
    </section>

@endsection