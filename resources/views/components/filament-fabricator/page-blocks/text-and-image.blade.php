@aware(['page'])

<section id="section-text_and_image" class="relative py-12 overflow-hidden lg:py-16">
    <div class="container">
        <div
            class="flex flex-col items-center gap-6 md:gap-12 lg:gap-24 @if ($imgright) md:flex-row-reverse @else md:flex-row @endif">
            <div class="w-full md:w-1/2">
                <x-curator-glider class="object-cover w-full rounded md:max-w-lg md:mx-auto" :media=$image
                    :srcset="['600w']"
                    sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
            </div>
            <div class="w-full text_and_image-content md:w-1/2">
                {!! $text !!}
            </div>
        </div>
    </div>
</section>
