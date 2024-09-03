@aware(['page', 'heading', 'description', 'image', 'btnText', 'btnUrl', 'textColor'])

@if ($items != null)
    <section id="section-hero" class="relative overflow-hidden">
        <div class="hero-slider">
            <div class=" swiper-wrapper">
                @foreach ($items as $item)
                    <div class="flex flex-col justify-center h-auto swiper-slide" wire:key={{ $loop->index }}>
                        @if ($item['image'])
                            <div
                                class="absolute top-0 left-0 w-full min-h-full lg:min-h-fit aspect-video @if ($item['bgoverlay']) before:bg-black before:opacity-25 before:w-full before:h-full before:absolute before:top-0 before:left-0 @endif">
                                <x-curator-glider class="object-cover w-full min-h-full lg:min-h-fit" :media="$item['image']"
                                    :srcset="['1600w', '800w']"
                                    sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
                            </div>
                        @endif
                        <div class="container relative z-10 max-w-5xl py-16 text-center md:py-24 lg:py-32">
                            @if ($item['heading'])
                                <h2 class="mb-4 md:mb-8 text-2xl font-bold text-center text-gray-800 [text-shadow:_0_0_8px_rgb(0_0_0_/_50%)] md:text-3xl lg:text-4xl"
                                    @if ($item['textColor']) style="color: {{ $item['textColor'] }}" @endif>
                                    {{ $item['heading'] }}
                                </h2>
                            @endif

                            @if ($item['description'])
                                <p class="max-w-2xl px-6 mx-auto mb-6 md:mb-10 text-center text-gray-600 lg:max-w-5xl lg:px-0 [text-shadow:_0_0_8px_rgb(0_0_0_/_75%)]"
                                    @if ($item['textColor']) style="color: {{ $item['textColor'] }}" @endif>
                                    {{ $item['description'] }}
                                </p>
                            @endif

                            @if ($item['btnText'] && $item['btnUrl'])
                                <a wire:navigate href="{{ $item['btnUrl'] }}"
                                    class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white transition-all rounded-lg shadow-lg bg-primary hover:bg-blue-700 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                                    {{ $item['btnText'] }}
                                    <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true"
                                        xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 14 10">
                                        <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                            stroke-width="2" d="M1 5h12m0 0L9 1m4 4L9 9" />
                                    </svg>
                                </a>
                            @endif

                        </div>
                    </div>
                @endforeach
            </div>

            <div class="swiper-pagination [&>.swiper-pagination-bullet]:bg-white"></div>

            <div class="text-white swiper-button-prev lg:left-10"></div>
            <div class="text-white swiper-button-next lg:right-10"></div>
        </div>
    </section>
@endif
