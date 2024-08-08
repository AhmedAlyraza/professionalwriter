<div class="w-full px-4 py-10 pb-24 mx-auto service-page sm:px-6 lg:px-8">
    <div class="container">
        <h1 class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
            {{ $service->title }}</h1>

        {{-- Start Breadcrumbs --}}
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex items-center space-x-1 md:space-x-2 rtl:space-x-reverse">
                <li class="inline-flex items-center">
                    <a wire:navigate href="/"
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">
                        <x-heroicon-c-home class="w-4 h-4 mr-2 text-gray-700" />
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="/services"
                            class="text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">Services</a>
                    </div>
                </li>
                <li aria-current="page">
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $service->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        {{-- End Breadcrumbs --}}

        <div class="service-body">
            @if ($service->featured_image_id)
                <div class="mb-8 service-image">
                    <x-curator-glider :media="$service->featured_image_id" class="object-cover w-full transition-all rounded-lg"
                        :srcset="['1200w', '800w', '400w']" sizes="(max-width: 600px) 100vw, (max-width: 1200px) 50vw, 33vw" />
                </div>
            @endif
            <div class="service-content">
                {!! $service->content !!}
            </div>
        </div>

    </div>
</div>
