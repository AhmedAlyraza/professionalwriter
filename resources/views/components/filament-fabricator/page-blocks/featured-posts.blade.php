@aware(['page'])
<section id="section-featured-posts" class="py-12 lg:py-16"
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

        @if ($posts)

            <div class="mt-10 swiper featured-posts-slider">
                <div class="pb-12 swiper-wrapper">
                    @foreach ($posts as $post)
                        <div class="swiper-slide" wire:key="{{ $loop->index }}">
                            <div class="cursor-pointer group" wire:key={{ $loop->index }}>
                                @if ($post->featured_image_id)
                                    <div class="overflow-hidden transition-all bg-gray-100 rounded-md hover:scale-105">
                                        <a wire:navigate href="{{ route('blog.detail', $post->slug) }}"
                                            aria-label="{{ $post->title }}" class="relative block aspect-video">
                                            <x-curator-glider :media="$post->featured_image_id"
                                                class="absolute inset-0 object-cover w-full h-full transition-all"
                                                :srcset="['400w']" />
                                        </a>
                                    </div>
                                @endif
                                <div>
                                    <div class="flex flex-wrap mb-3">
                                        <a wire:navigate href="{{ route('blog.category', $post->category->slug) }}"
                                            aria-label="{{ $post->category->name }}" class="mt-3 mr-3">
                                            <span
                                                class="inline-block px-3 py-2 text-xs font-medium tracking-wider text-blue-700 uppercase rounded-md bg-blue-50 hover:scale-105">
                                                {{ $post->category->name }}
                                            </span>
                                        </a>
                                    </div>

                                    <div class="mt-3 text-xl font-semibold leading-snug tracking-tight">
                                        <a wire:navigate href="{{ route('blog.detail', $post->slug) }}"
                                            aria-label="{{ $post->title }}">
                                            <span
                                                class="bg-gradient-to-r from-blue-200 to-blue-100 bg-[length:0px_10px] bg-left-bottom bg-no-repeat transition-[background-size] duration-500 hover:bg-[length:100%_3px] group-hover:bg-[length:100%_10px]">
                                                {{ $post->title }}
                                            </span>
                                        </a>
                                    </div>

                                    <div class="flex flex-wrap items-center space-x-3 text-gray-500">

                                        <p class="mt-3 text-sm truncate">
                                            {{ $post->created_at->format('F d, Y') }}
                                        </p>

                                    </div>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>


                <div class="swiper-pagination"></div>

            </div>
        @endif
    </div>

</section>
