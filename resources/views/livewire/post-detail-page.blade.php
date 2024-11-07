<x-slot:description>{{ $post->meta_description }}</x-slot>

<div class="w-full py-10 pb-24 mx-auto article-page post-page sm:px-6 lg:px-8">
    <div class="container">

        <div class="flex flex-wrap mb-3">
            <a wire:navigate href="{{ route('blog.category', $post->category->slug) }}"
                aria-label="{{ $post->category->name }}" class="mt-3 mr-3">
                <span
                    class="inline-block px-3 py-2 text-xs font-medium tracking-wider text-blue-700 uppercase rounded-md bg-blue-50 hover:scale-105">
                    {{ $post->category->name }}
                </span>
            </a>
        </div>

        <h1 class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-4 lg:text-4xl dark:text-white">
            {{ $post->title }}</h1>

        <p class="mb-4 text-sm truncate">
            {{ $post->created_at->format('F d, Y') }}
        </p>

        {{-- Start Breadcrumbs --}}
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center space-x-1 gap-y-2 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a wire:navigate href="/"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">
                        <x-heroicon-c-home class="w-4 h-4 mr-2 text-gray-700" />
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="{{ route('blog') }}"
                            class="text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">Blogs</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $post->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        {{-- End Breadcrumbs --}}

        <div class="lg:grid lg:grid-cols-4 lg:gap-12">
            <div class="article-body lg:col-span-3">
                @if ($post->featured_image_id)
                    <div class="mb-8 article-image">
                        <x-curator-glider :media="$post->featured_image_id" class="object-cover w-full transition-all rounded-lg"
                            :srcset="['1000w', '600w', '600w']"
                            sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
                    </div>
                @endif
                <div class="article-content">
                    @if ($post->content)
                        {!! tiptap_converter()->asHTML($post->content) !!}
                    @endif
                </div>
            </div>
            <div class="article-sidebar">
                <div class="similar-posts">
                    <h4 class="mb-6 text-2xl font-bold">Similar Posts</h4>
                    @foreach ($similar_posts as $similar_post)
                        <div class="mb-8 cursor-pointer group" wire:key={{ $loop->index }}>
                            @if ($similar_post->featured_image_id)
                                <div class="overflow-hidden transition-all bg-gray-100 rounded-md hover:scale-105">
                                    <a wire:navigate href="{{ route('blog.detail', $similar_post->slug) }}"
                                        aria-label="{{ $similar_post->title }}" class="relative block aspect-video">
                                        <x-curator-glider :media="$similar_post->featured_image_id"
                                            class="absolute inset-0 object-cover w-full h-full transition-all"
                                            :srcset="['600w']" />
                                    </a>
                                </div>
                            @endif
                            <div>

                                <div class="mt-3 text-lg font-semibold leading-snug tracking-tight">
                                    <a wire:navigate href="{{ route('blog.detail', $similar_post->slug) }}"
                                        aria-label="{{ $similar_post->title }}">
                                        <span
                                            class="bg-gradient-to-r from-blue-200 to-blue-100 bg-[length:0px_10px] bg-left-bottom bg-no-repeat transition-[background-size] duration-500 hover:bg-[length:100%_3px] group-hover:bg-[length:100%_10px]">
                                            {{ $similar_post->title }}
                                        </span>
                                    </a>
                                </div>

                                <div class="flex flex-wrap items-center space-x-3 text-gray-500">

                                    <p class="mt-2 text-sm truncate">
                                        {{ $similar_post->created_at->format('F d, Y') }}
                                    </p>

                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

    </div>
</div>
