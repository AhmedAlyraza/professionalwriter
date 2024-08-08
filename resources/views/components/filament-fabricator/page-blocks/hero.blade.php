@aware(['page', 'heading', 'description', 'image', 'btnText', 'btnUrl', 'textColor'])


<section id="section-hero" class="relative py-32 overflow-hidden md:py-24 lg:py-32">

    @if ($image)
        <div
            class="absolute top-0 left-0 w-full min-h-full lg:min-h-fit aspect-video @if ($bgoverlay) before:bg-black before:opacity-15 before:w-full before:h-full before:absolute before:top-0 before:left-0 @endif">
            <x-curator-glider class="object-cover w-full min-h-full lg:min-h-fit" :media=$image :srcset="['1600w', '800w', '400w']"
                sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
        </div>
    @endif
    <div class="container relative z-10 max-w-5xl text-center">
        @if ($heading)
            <h2 class="mb-8 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl"
                @if ($textColor) style="color: {{ $textColor }}" @endif>{{ $heading }}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-5xl mx-auto mb-10 text-center text-gray-600"
                @if ($textColor) style="color: {{ $textColor }}" @endif>{{ $description }}
            </p>
        @endif

        @if ($btnText && $btnUrl)
            <a wire:navigate href="{{ $btnUrl }}"
                class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                {{ $btnText }}
                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 5h12m0 0L9 1m4 4L9 9" />
                </svg>
            </a>
        @endif

    </div>
</section>
