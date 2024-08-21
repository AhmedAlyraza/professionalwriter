@aware(['page'])
<section id="section-video-testimonials"
    class="relative py-12 overflow-hidden lg:py-16 bg-gradient-to-r from-purple-500 to-pink-500">
    <div class="container">
        @if ($heading)
            <h2
                class="@if ($description) mb-6 @endif text-3xl font-semibold text-center text-gray-50 md:text-3xl lg:text-4xl">
                {{ $heading }}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-2xl mx-auto text-center text-gray-50 lg:max-w-5xl">{{ $description }}
            </p>
        @endif

        @if ($items)
            <div class="swiper video-testimonial-slider">
                <div class="py-14 swiper-wrapper">
                    @foreach ($items as $item)
                        <div class="swiper-slide" wire:key={{ $loop->index }}>
                            <div class="relative max-w-5xl mx-auto">
                                <div class="w-full p-8 mb-8 bg-gray-100 rounded-lg md:pr-24 md:w-7/12 lg:w-8/12 md:mb-0">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="currentColor"
                                        class="block mb-4 text-pink-500 rotate-180 w-7 h-7"
                                        viewBox="0 0 975.036 975.036">
                                        <path
                                            d="M925.036 57.197h-304c-27.6 0-50 22.4-50 50v304c0 27.601 22.4 50 50 50h145.5c-1.9 79.601-20.4 143.3-55.4 191.2-27.6 37.8-69.399 69.1-125.3 93.8-25.7 11.3-36.8 41.7-24.8 67.101l36 76c11.6 24.399 40.3 35.1 65.1 24.399 66.2-28.6 122.101-64.8 167.7-108.8 55.601-53.7 93.7-114.3 114.3-181.9 20.601-67.6 30.9-159.8 30.9-276.8v-239c0-27.599-22.401-50-50-50zM106.036 913.497c65.4-28.5 121-64.699 166.9-108.6 56.1-53.7 94.4-114.1 115-181.2 20.6-67.1 30.899-159.6 30.899-277.5v-239c0-27.6-22.399-50-50-50h-304c-27.6 0-50 22.4-50 50v304c0 27.601 22.4 50 50 50h145.5c-1.9 79.601-20.4 143.3-55.4 191.2-27.6 37.8-69.4 69.1-125.3 93.8-25.7 11.3-36.8 41.7-24.8 67.101l35.9 75.8c11.601 24.399 40.501 35.2 65.301 24.399z">
                                        </path>
                                    </svg>
                                    <p class="mb-6 text-xl font-medium text-blue-500 md:text-2xl lg:text-3xl">
                                        {{ $item['text'] }}
                                    </p>
                                    <p class="inline-flex items-center">
                                        <span class="flex flex-col flex-grow"><span
                                                class="font-medium text-gray-900 title-font">{{ $item['author'] }}</span>
                                        </span>
                                    </p>
                                </div>
                                <div
                                    class="w-full overflow-hidden rounded-lg testimonial-video md:w-[375px] lg:w-[400px] md:absolute md:right-0 md:top-1/2 md:-translate-y-1/2">
                                    @if ($item['video'])
                                        <video class="w-full" controls>
                                            <source src="{{ urldecode(url('storage', $item['video'])) }}"
                                                type="video/mp4">
                                            Your browser does not support the video tag.
                                        </video>
                                    @endif
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="swiper-pagination [&>.swiper-pagination-bullet]:bg-gray-50"></div>

                <div class="hidden swiper-button-prev text-gray-50 md:block"></div>
                <div class="hidden swiper-button-next text-gray-50 md:block"></div>
            </div>
        @endif
    </div>
</section>
