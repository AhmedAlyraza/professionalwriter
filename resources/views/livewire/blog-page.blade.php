<div class="w-full px-4 py-10 pb-24 mx-auto sm:px-6 lg:px-8">
    <div class="container">

        <h1 class="mb-8 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl ">Our Blog</h1>

        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <div class="cursor-pointer group" wire:key={{ $loop->index }}>
                    @if ($post->featured_image)
                        <div class="overflow-hidden transition-all bg-gray-100 rounded-md hover:scale-105">
                            <a wire:navigate href="/blog/{{ $post->slug }}" aria-label="{{ $post->title }}"
                                class="relative block aspect-video">
                                <img src="{{ url('storage', $post->featured_image) }}" alt="{{ $post->title }}"
                                    class="object-cover w-full h-auto transition-all"
                                    style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                            </a>
                        </div>
                    @endif
                    <div>
                        <div class="flex flex-wrap mb-3">
                            <a wire:navigate href="/blog-category/{{ $post->category->slug }}"
                                aria-label="{{ $post->category->name }}" class="mt-3 mr-3">
                                <span
                                    class="inline-block px-3 py-2 text-xs font-medium tracking-wider text-blue-700 uppercase rounded-md bg-blue-50 hover:scale-105">
                                    {{ $post->category->name }}
                                </span>
                            </a>
                        </div>

                        <div class="mt-3 text-xl font-semibold leading-snug tracking-tight">
                            <a wire:navigate href="/blog/{{ $post->slug }}" aria-label="{{ $post->title }}">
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
            @endforeach
        </div>


        <div class="flex justify-center mt-6 pagination-container">
            {{ $posts->links() }}
        </div>

    </div>
</div>
