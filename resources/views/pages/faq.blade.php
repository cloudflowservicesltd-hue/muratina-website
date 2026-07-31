@extends('layouts.app')
@section('content')

    <section class="container-narrow pt-16 pb-10 text-center">
        <p class="heading-script text-lg">Got Questions?</p>
        <h1 class="font-display text-4xl md:text-6xl mt-2">Frequently Asked</h1>
    </section>

    <section class="container-narrow pb-16" x-data="{ open: null }">
        @php
            $faqs = [
                [
                    'cat' => 'About the brew',
                    'items' => [
                        ['q' => 'What is muratina?', 'a' => 'Muratina is a traditional Kikuyu alcoholic brew made from honey, water, and a herbal mix called <em>miti</em>. It ferments inside a dried calabash gourd for two to three weeks before bottling.'],
                        ['q' => 'How strong is muratina?', 'a' => "Our Classic and Ceremony pack are about 5% ABV. The Premium, aged longer, is around 6% ABV."],
                        ['q' => 'What does it taste like?', 'a' => "Lightly sweet, smooth, with a faint herbal finish and natural effervescence. Not heavy like spirits — closer to a craft mead."],
                        ['q' => 'Is it legal in Kenya?', 'a' => "Yes. We operate fully within Kenyan alcohol regulations and verify age 18+ at every point of sale."],
                    ],
                ],
                [
                    'cat' => 'Ordering & delivery',
                    'items' => [
                        ['q' => 'How do I order?', 'a' => 'Tap any "Order on WhatsApp" button — your selected product and price pre-fills a message in WhatsApp. Confirm with us and we schedule a weekend delivery.'],
                        ['q' => 'When can I order?', 'a' => "Monday to Friday, 8 AM – 6 PM. After Friday 2 PM your order goes to the next weekend."],
                        ['q' => 'When do you deliver?', 'a' => "Saturday or Sunday, anywhere in Greater Nairobi."],
                        ['q' => 'How do I pay?', 'a' => "Cash on delivery or M-Pesa (Till number shared at confirmation)."],
                    ],
                ],
                [
                    'cat' => 'Storage & shelf life',
                    'items' => [
                        ['q' => 'How long does muratina last?', 'a' => "Unopened: 6 months in a cool dark place. Once opened: keep refrigerated and drink within 3 days."],
                        ['q' => 'How should I store it?', 'a' => "Upright, away from direct sunlight. No need to refrigerate until opened."],
                        ['q' => 'Does it need to be chilled?', 'a' => "Best served chilled, around 6–8°C. Ice is welcome for the Classic; the Premium is great at cellar temperature too."],
                    ],
                ],
            ];
        @endphp

        <div class="grid gap-10 md:grid-cols-2">
            @foreach($faqs as $groupIdx => $group)
                <div>
                    <h2 class="font-display text-2xl mb-4 flex items-center gap-2">
                        <i class="bx bx-help-circle text-muratina-700"></i>
                        {{ $group['cat'] }}
                    </h2>
                    <div class="space-y-3">
                        @foreach($group['items'] as $i => $item)
                            @php $id = "faq-{$groupIdx}-{$i}"; @endphp
                            <div class="card overflow-hidden">
                                <button type="button"
                                        @click="open === '{{ $id }}' ? open = null : open = '{{ $id }}'"
                                        class="w-full flex items-center justify-between gap-3 p-5 text-left">
                                    <span class="font-medium text-muratina-900">{{ $item['q'] }}</span>
                                    <i class="bx text-2xl text-muratina-700 transition-transform"
                                       :class="open === '{{ $id }}' ? 'bx-minus' : 'bx-plus'"></i>
                                </button>
                                <div x-show="open === '{{ $id }}'" x-collapse x-cloak class="px-5 pb-5 text-sm text-muratina-800/80 leading-relaxed">
                                    {!! $item['a'] !!}
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endforeach
        </div>
    </section>

@endsection
