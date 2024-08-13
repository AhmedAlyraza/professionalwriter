<x-slot:description>{{ $service->meta_description }}</x-slot>

<div class="w-full py-10 pb-24 mx-auto service-page">
    <div class="container">
        <h1 class="mb-4 text-3xl font-extrabold leading-tight text-gray-900 lg:mb-6 lg:text-4xl dark:text-white">
            {{ $service->title }}</h1>

        {{-- Start Breadcrumbs --}}
        <nav class="flex mb-8" aria-label="Breadcrumb">
            <ol class="inline-flex flex-wrap items-center space-x-1 gap-y-2 md:space-x-2 rtl:space-x-reverse">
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
                        <a wire:navigate href="{{ route('service') }}"
                            class="text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">Services</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="{{ route('service.category', $service->category->slug) }}"
                            class="text-sm font-medium text-gray-700 hover:text-blue-600 dark:text-gray-400 dark:hover:text-white">{{ $service->category->name }}</a>
                    </div>
                </li>
                <li aria-current="page" class="ml-0 md:ml-1">
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <span class="text-sm font-medium text-gray-500 dark:text-gray-400">{{ $service->title }}</span>
                    </div>
                </li>
            </ol>
        </nav>
        {{-- End Breadcrumbs --}}

        <div class="lg:grid lg:grid-cols-4 lg:gap-12">
            <div class="mb-12 service-body lg:col-span-3 lg:mb-0">
                @if ($service->featured_image_id)
                    <div class="mb-8 service-image">
                        <x-curator-glider :media="$service->featured_image_id" class="object-cover w-full transition-all rounded-lg"
                            :srcset="['1200w', '800w', '400w']" sizes="(max-width: 600px) 100vw, (max-width: 1200px) 50vw, 33vw" />
                    </div>
                @endif
                <div class="service-content">
                    {!! $service->content !!}
                </div>
                <div class="mt-12 text-center">
                    <a wire:navigate
                        class="inline-flex px-12 py-4 text-2xl font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        href="{{ route('checkout') }}">
                        Order Now
                    </a>
                </div>
            </div>
            <div class="service-sidebar">
                @if ($categories)
                    <div class="service-categories">
                        <h4 class="mb-6 text-2xl font-bold">Categories</h4>
                        <ul>
                            @foreach ($categories as $category)
                                <li class="mb-2" wire:key={{ $loop->index }}>
                                    <a wire:navigate href="{{ route('service.category', $category->slug) }}"
                                        aria-label="{{ $category->name }}" class="">
                                        <span
                                            class="inline-block px-3 py-2 text-xs font-medium tracking-wider text-blue-700 uppercase transition-all rounded-md bg-blue-50 hover:scale-105">
                                            {{ $category->name }}
                                        </span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                @endif
                <div class="mt-8 pricing-sidebar">
                    <h4 class="mb-6 text-2xl font-bold">Price Calculator</h4>
                    <livewire:pricing-section />
                </div>
                <div class="mt-8 text-center">
                    <a wire:navigate
                        class="inline-flex items-center justify-center w-full px-8 py-3 text-base font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        href="{{ route('checkout') }}">
                        Order Now
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
