@extends('layouts.app')
@section('content')

    <article class="container-narrow py-16 max-w-3xl">
        <a href="{{ route('blog.index') }}" class="text-sm text-muratina-700 hover:underline inline-flex items-center gap-1">
            <i class="bx bx-left-arrow-alt"></i> All articles
        </a>

        <header class="mt-6">
            <p class="heading-script text-lg">{{ $post->category }}</p>
            <h1 class="font-display text-4xl md:text-5xl mt-2 leading-tight">{{ $post->title }}</h1>
            <div class="mt-4 flex items-center gap-3 text-xs text-muratina-600">
                <span><i class="bx bx-calendar align-middle"></i> {{ \Carbon\Carbon::parse($post->published_at)->locale('en')->format('M d, Y') }}</span>
                <span><i class="bx bx-time align-middle"></i> {{ $post->reading_time }} min read</span>
            </div>
        </header>

        <div class="aspect-[16/9] overflow-hidden rounded-2xl mt-8">
            <img src="{{ $post->imageUrl() }}" alt="{{ $post->title }}" class="w-full h-full object-cover" />
        </div>

        <div class="prose-content mt-10 space-y-5 text-muratina-800/90 leading-relaxed text-base">
            {!! $post->body !!}
        </div>

        <div class="mt-14 card p-8 text-center">
            <h3 class="font-display text-2xl">Ready to try it?</h3>
            <p class="text-muratina-800/80 mt-2">Order via WhatsApp and we'll deliver on the weekend.</p>
            <a href="{{ route('shop') }}" class="btn-whatsapp mt-5 inline-flex">
                <i class="bx bxl-whatsapp text-lg"></i>
                <span>Shop & Order</span>
            </a>
        </div>
    </article>

    <style>
        .prose-content h2 {
            font-family: var(--font-display);
            font-size: 1.5rem;
            margin-top: 2rem;
            color: var(--color-muratina-900);
        }
        .prose-content h3 {
            font-family: var(--font-display);
            font-size: 1.25rem;
            margin-top: 1.25rem;
            color: var(--color-muratina-900);
        }
        .prose-content ul {
            list-style: disc;
            padding-left: 1.5rem;
        }
        .prose-content li { margin-top: 0.25rem; }
        .prose-content em { color: var(--color-muratina-700); font-style: italic; }
    </style>

@endsection