<div class="w-full px-4 py-10 pb-24 mx-auto sm:px-6 lg:px-8">
    <div class="container">

        <h1 class="mb-8 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl ">{{ $heading }}</h1>

        {{-- Start Breadcrumbs --}}
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-left class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="/blog"
                            class="text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">All
                            Post</a>
                    </div>
                </li>
            </ol>
        </nav>
        {{-- End Breadcrumbs --}}

        <div class="grid gap-12 md:grid-cols-2 lg:grid-cols-3">
            @foreach ($posts as $post)
                <div class="cursor-pointer group" wire:key={{ $loop->index }}>
                    <div class="overflow-hidden transition-all bg-gray-100 rounded-md hover:scale-105">
                        <a wire:navigate href="/blog/{{ $post->slug }}" aria-label="{{ $post->title }}"
                            class="relative block aspect-video">
                            <img src="{{ url('storage', $post->featured_image) }}" alt="{{ $post->title }}"
                                class="object-cover w-full h-auto transition-all"
                                style="position: absolute; height: 100%; width: 100%; inset: 0px; color: transparent;">
                        </a>
                    </div>
                    <div>
                        <div class="flex flex-wrap mb-3">
                            <a wire:navigate href="/blog-category/{{ $post->category->slug }}"
                                aria-label="{{ $post->category->name }}" class="mt-3 mr-3">
                                <span
                                    class="inline-block px-3 py-2 text-xs font-medium tracking-wider text-indigo-700 uppercase rounded-md bg-indigo-50 hover:scale-105">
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
                            {{-- <span class="mt-3 text-xs text-gray-300">•</span>
                            <span class="mt-3 text-sm text-gray-500">
                                {{ $post->content->read_time(180) }}
                            </span> --}}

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
