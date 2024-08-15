@aware(['page'])



<section id="section-expert-team" class="py-12 lg:py-16"
    @if ($bgcolor) style="background-color: {{ $bgcolor }}" @endif>
    <div class="container">
        @if ($heading)
            <h2 class="mb-6 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl">{{ $heading }}
            </h2>
        @endif

        @if ($description)
            <p class="max-w-2xl mx-auto text-center text-gray-500 lg:max-w-5xl">{{ $description }}
            </p>
        @endif

        @if ($images)
            <div class="py-16 swiper lg:px-12 expert-team-slider">
                <div class=" swiper-wrapper">
                    @foreach ($images as $image)
                        <div class="swiper-slide" wire:key="{{ $loop->index }}">
                            <x-curator-glider class="object-cover mx-auto" :media=$image />
                        </div>
                    @endforeach
                </div>
                <div class="swiper-pagination"></div>

                <div class="hidden swiper-button-prev md:block"></div>
                <div class="hidden swiper-button-next md:block"></div>
            </div>
        @endif()
    </div>
</section>
