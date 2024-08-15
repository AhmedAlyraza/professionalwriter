@aware(['page'])

<section id="section-testimonials" class="relative py-12 overflow-hidden lg:py-16"
    @if ($bgcolor) style="background-color: {{ $bgcolor }}" @endif>

    @if ($textcolor)
        <style>
            .testimonial-slider .swiper-pagination-bullet-active {
                background: {{ $textcolor }};
            }
        </style>
    @endif

    @if ($image)
        <div
            class="absolute top-0 left-0 w-full min-h-full lg:min-h-fit aspect-video @if ($bgoverlay) before:bg-gradient-to-b before:from-[#1c64f2b3] before:to-[#1c64f2b3] before:w-full before:h-full before:absolute before:top-0 before:left-0 @endif">
            <x-curator-glider class="object-cover w-full min-h-full lg:min-h-fit" :media=$image :srcset="['1600w', '800w', '400w']"
                sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
        </div>
    @endif
    <div class="container relative z-10" @if ($textcolor) style="color: {{ $textcolor }}" @endif>
        @if ($heading)
            <h2
                class="@if ($description) mb-6 @endif text-3xl font-bold text-center md:text-3xl lg:text-4xl">
                {{ $heading }}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-2xl mx-auto text-center lg:max-w-5xl">{{ $description }}
            </p>
        @endif

        @if ($items)
            <div class="swiper testimonial-slider">
                <div class="items-center py-12 swiper-wrapper">
                    @foreach ($items as $item)
                        <div class="swiper-slide" wire:key={{ $loop->index }}>
                            <div class="w-full mx-auto text-center lg:w-3/4">
                                {{-- <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                    class="inline-block w-8 h-8 mb-8 text-gray-400" viewBox="0 0 975.036 975.036">
                                    <path
                                        d="M925.036 57.197h-304c-27.6 0-50 22.4-50 50v304c0 27.601 22.4 50 50 50h145.5c-1.9 79.601-20.4 143.3-55.4 191.2-27.6 37.8-69.399 69.1-125.3 93.8-25.7 11.3-36.8 41.7-24.8 67.101l36 76c11.6 24.399 40.3 35.1 65.1 24.399 66.2-28.6 122.101-64.8 167.7-108.8 55.601-53.7 93.7-114.3 114.3-181.9 20.601-67.6 30.9-159.8 30.9-276.8v-239c0-27.599-22.401-50-50-50zM106.036 913.497c65.4-28.5 121-64.699 166.9-108.6 56.1-53.7 94.4-114.1 115-181.2 20.6-67.1 30.899-159.6 30.899-277.5v-239c0-27.6-22.399-50-50-50h-304c-27.6 0-50 22.4-50 50v304c0 27.601 22.4 50 50 50h145.5c-1.9 79.601-20.4 143.3-55.4 191.2-27.6 37.8-69.4 69.1-125.3 93.8-25.7 11.3-36.8 41.7-24.8 67.101l35.9 75.8c11.601 24.399 40.501 35.2 65.301 24.399z">
                                    </path>
                                </svg> --}}
                                <p class="text-lg leading-relaxed">{{ $item['text'] }}</p>
                                <div
                                    class="flex items-center justify-center gap-2 mt-4 mb-3 text-yellow-300 star-rating">
                                    <x-heroicon-s-star class="w-5 h-5" />
                                    <x-heroicon-s-star class="w-5 h-5" />
                                    <x-heroicon-s-star class="w-5 h-5" />
                                    <x-heroicon-s-star class="w-5 h-5" />
                                    <x-heroicon-s-star class="w-5 h-5" />
                                </div>
                                <p class="font-semibold">{{ $item['author'] }}</p>
                            </div>
                        </div>
                    @endforeach
                </div>


                <div class="swiper-pagination"></div>

                <div class="hidden swiper-button-prev md:block"
                    @if ($textcolor) style="color: {{ $textcolor }}" @endif></div>
                <div class="hidden swiper-button-next md:block"
                    @if ($textcolor) style="color: {{ $textcolor }}" @endif></div>
            </div>
        @endif
    </div>
</section>
