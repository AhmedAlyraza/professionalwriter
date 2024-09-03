<div class="w-full py-10 pb-24 mx-auto sm:px-6 lg:px-8">
    <div class="container">

        <h1 class="mb-6 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-4xl">{{ $category->name }}</h1>

        @if ($category->description)
            <p class="max-w-2xl mx-auto mb-8 text-center lg:max-w-5xl">{{ $category->description }}
            </p>
        @endif

        @if ($category->featured_image_id)
            <div class="mb-8 service-image">
                <x-curator-glider :media="$category->featured_image_id" class="object-cover w-full transition-all" :srcset="['1600w', '800w']"
                    sizes="(max-width: 480px) 33vw, (max-width: 1024px) 50vw, (max-width: 1200px) 100vw, 100vw" />
            </div>
        @endif

        <div class="grid gap-4 sm:grid-cols-1 md:grid-cols-2 lg:grid-cols-3 sm:gap-10">
            @foreach ($services as $service)
                <a wire:navigate wire:key={{ $loop->index }}
                    class="flex flex-col transition bg-white border shadow-sm group rounded-xl hover:shadow-md dark:bg-slate-900 dark:border-gray-800 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                    href="{{ route('service.detail', ['category_slug' => $service->category->slug, 'slug' => $service->slug]) }}">
                    <div class="p-4 md:p-6">
                        @if ($service->featured_image_id)
                            <div class="overflow-hidden min-h-60 max-h-60 mb-4">
                                <x-curator-glider :media="$service->featured_image_id"
                                    class="object-cover w-full transition-all duration-200 group-hover:scale-105 min-h-60 max-h-60"
                                    :srcset="['480w']" />
                            </div>
                        @endif
                        <div class="flex items-center justify-between">
                            <div class="">
                                <h3
                                    class="text-2xl font-semibold text-gray-800 group-hover:text-primary dark:group-hover:text-gray-400 dark:text-gray-200">
                                    {{ $service->title }}
                                </h3>
                            </div>
                            <div class="">
                                <svg class="flex-shrink-0 w-5 h-5" xmlns="http://www.w3.org/2000/svg" width="24"
                                    height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="m9 18 6-6-6-6" />
                                </svg>
                            </div>
                        </div>
                    </div>
                </a>
            @endforeach



        </div>

    </div>
</div>
