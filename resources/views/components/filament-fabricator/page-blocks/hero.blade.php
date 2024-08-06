@aware(['page', 'heading', 'description', 'image', 'btnText', 'btnUrl', 'textColor'])


<section id="section-hero" class="relative py-32 overflow-hidden md:py-32">

    @if($image)
    <div class="absolute top-0 left-0 w-full aspect-video">
            <x-curator-glider
                class="object-cover w-full"
                :media=$image
            />
        </div>
    @endif
    <div class="container relative z-10 max-w-5xl text-center">
        @if($heading)
            <h2
                class="mb-8 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl"
                @if($textColor) style="color: {{$textColor}}" @endif>{{ $heading }}</h2>
        @endif

        @if($description)
            <p class="max-w-5xl mx-auto mb-10 text-center text-gray-600"
            @if($textColor) style="color: {{$textColor}}" @endif>{{ $description }}</p>
        @endif

        @if($btnText && $btnUrl)
            <a wire:navigate
                class="py-2.5 px-4 inline-flex items-center mx-auto gap-x-2 text-sm font-semibold rounded-lg border border-transparent bg-blue-600 text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                href="{{$btnUrl}}">
                {{$btnText}}
                </a>
        @endif

    </div>
</div>
