@php
    /** @var \Illuminate\Database\Eloquent\Collection<\App\Models\Testimonial> $testimonials */
    $testimonials = $testimonials ?? collect();
@endphp

@if($testimonials->isNotEmpty())
<div class="grid gap-8 md:grid-cols-3">
    @foreach($testimonials as $t)
        @php
            $video   = $t->videoUrl();
            $poster  = $t->posterUrl();
            $isLocal = $video && !str_starts_with($video, 'http');
            $isYT    = $video && str_contains($video, 'youtube.com/embed');
        @endphp
        <article class="card overflow-hidden flex flex-col"
                 x-data="{ open: false }">

            {{-- Video frame --}}
            <div class="relative aspect-[9/16] bg-muratina-900 overflow-hidden">
                @if($isYT)
                    {{-- YouTube embed (loaded on click) --}}
                    <template x-if="open">
                        <iframe
                            src="{{ $video }}"
                            class="absolute inset-0 w-full h-full"
                            frameborder="0"
                            allow="autoplay; encrypted-media; picture-in-picture"
                            allowfullscreen></iframe>
                    </template>
                    {{-- Cover (poster or solid) --}}
                    <div x-show="!open" @click="open = true" class="absolute inset-0 cursor-pointer flex items-center justify-center"
                         @if($poster) style="background-image: url('{{ $poster }}'); background-size: cover; background-position: center;" @endif>
                        <span class="inline-flex items-center justify-center w-16 h-16 rounded-full bg-white/90 text-muratina-800 shadow-xl">
                            <i class="bx bx-play text-3xl"></i>
                        </span>
                    </div>
                @elseif($video)
                    {{-- Direct mp4/webm — autoplay loop muted --}}
                    <video
                        src="{{ $video }}"
                        @if($poster) poster="{{ $poster }}" @endif
                        class="absolute inset-0 w-full h-full object-cover"
                        autoplay muted loop playsinline preload="metadata"></video>
                @else
                    <div class="absolute inset-0 flex items-center justify-center text-white/60">
                        <i class="bx bx-video text-5xl"></i>
                    </div>
                @endif

                {{-- Rating badge --}}
                <span class="absolute top-3 right-3 pill bg-white/90 text-muratina-800 shadow">
                    @for($i=0; $i<5; $i++)
                        <i class="bx {{ $i < $t->rating ? 'bxs-star' : 'bx-star' }} text-amber-500"></i>
                    @endfor
                </span>
            </div>

            {{-- Caption --}}
            <div class="p-5 flex-1 flex flex-col">
                <p class="heading-script italic text-base">{{ $t->name }}</p>
                @if($t->location)
                    <p class="text-xs uppercase tracking-widest text-muratina-600">{{ $t->location }}</p>
                @endif
                @if($t->quote)
                    <p class="mt-3 text-sm text-muratina-800/80 leading-relaxed line-clamp-3">{{ $t->quote }}</p>
                @endif
            </div>
        </article>
    @endforeach
</div>
@else
    <div class="text-center text-muratina-600 italic py-12">
        Video testimonials will appear here once added in the admin.
    </div>
@endif
