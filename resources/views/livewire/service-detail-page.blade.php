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
                        class="inline-flex items-center text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">
                        <x-heroicon-c-home class="w-4 h-4 mr-2 text-gray-700" />
                        Home
                    </a>
                </li>
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="{{ route('service') }}"
                            class="text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">Solutions</a>
                    </div>
                </li>
                <li>
                    <div class="flex items-center">
                        <x-heroicon-c-chevron-right class="w-5 h-5 mr-2 text-gray-700" />
                        <a wire:navigate href="{{ route('service.category', $service->category->slug) }}"
                            class="text-sm font-medium text-gray-700 hover:text-primary dark:text-gray-400 dark:hover:text-white">{{ $service->category->name }}</a>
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

        <div class="lg:grid lg:grid-cols-4 lg:gap-16">
            <div class="mb-12 service-body lg:col-span-3 lg:mb-0">
                @if ($service->featured_image_id)
                    <div class="mb-8 service-image">
                        <x-curator-glider :media="$service->featured_image_id" class="object-cover w-full transition-all rounded-lg"
                            :srcset="['1200w', '800w', '600w']" sizes="(max-width: 600px) 100vw, (max-width: 1200px) 50vw, 33vw" />
                    </div>
                @endif
                <div class="service-content">
                    @if ($service->content)
                        {!! tiptap_converter()->asHTML($service->content) !!}
                    @endif
                </div>
                <div class="mt-12 text-center">
                    <a wire:navigate
                        class="inline-flex px-12 py-4 text-2xl font-medium text-center text-white bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:outline-none focus:ring-blue-300 dark:bg-blue-600 dark:hover:bg-blue-700 dark:focus:ring-blue-800"
                        href="{{ route('order') }}">
                        Order Now
                    </a>
                </div>
            </div>
            <div class="md:w-2/4 md:mx-auto lg:w-full lg:sticky lg:top-28 service-sidebar lg:h-max">
                @if ($categories)
                    <div class="shadow-sm service-categories">
                        <h4 class="px-4 py-2 text-xl font-medium text-white bg-primary rounded-t-md">Categories
                        </h4>
                        <ul class="px-4 py-2 border divide-y bg-slate-50 border-slate-200 rounded-b-md">
                            @foreach ($categories as $category)
                                @if (count($category->services) > 0)
                                    <li class="py-2" wire:key={{ $loop->index }}>
                                        <a class="flex items-center rounded-lg group gap-x-2.5 hover:text-primary dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                                            wire:navigate href="{{ route('service.category', $category->slug) }}">
                                            <svg class=" text-gray-600 group-hover:text-primary shrink-0 size-3.5 dark:text-neutral-200"
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                <path d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                                <path d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                            </svg>
                                            <div class="grow">
                                                <p
                                                    class="text-sm text-gray-600 group-hover:text-primary dark:text-neutral-200">
                                                    {{ $category->name }}</p>
                                            </div>
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    </div>
                @endif

                <div class="mt-8 shadow-sm">
                    <h4 class="px-4 py-2 text-xl font-medium text-white bg-primary rounded-t-md">Benefits You Get
                    </h4>
                    <ul class="px-4 py-4 space-y-2.5 border bg-slate-50 border-slate-200 rounded-b-md">
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        Customer support 24/7</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        100% satisfaction guaranteed</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        100% confidentiality</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        On-time help provided</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        Contact directly to helper</p>
                                </div>
                            </div>
                        </li>
                        <li>
                            <div
                                class="flex items-center rounded-lg gap-x-1 dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700">
                                <svg class="w-5 text-[#6ad153] dark:text-white" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12 2c-.791 0-1.55.314-2.11.874l-.893.893a.985.985 0 0 1-.696.288H7.04A2.984 2.984 0 0 0 4.055 7.04v1.262a.986.986 0 0 1-.288.696l-.893.893a2.984 2.984 0 0 0 0 4.22l.893.893a.985.985 0 0 1 .288.696v1.262a2.984 2.984 0 0 0 2.984 2.984h1.262c.261 0 .512.104.696.288l.893.893a2.984 2.984 0 0 0 4.22 0l.893-.893a.985.985 0 0 1 .696-.288h1.262a2.984 2.984 0 0 0 2.984-2.984V15.7c0-.261.104-.512.288-.696l.893-.893a2.984 2.984 0 0 0 0-4.22l-.893-.893a.985.985 0 0 1-.288-.696V7.04a2.984 2.984 0 0 0-2.984-2.984h-1.262a.985.985 0 0 1-.696-.288l-.893-.893A2.984 2.984 0 0 0 12 2Zm3.683 7.73a1 1 0 1 0-1.414-1.413l-4.253 4.253-1.277-1.277a1 1 0 0 0-1.415 1.414l1.985 1.984a1 1 0 0 0 1.414 0l4.96-4.96Z"
                                        clip-rule="evenodd" />
                                </svg>


                                <div class="grow">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">
                                        Unique ideas and thoughts</p>
                                </div>
                            </div>
                        </li>
                    </ul>
                </div>

            </div>
        </div>
    </div>
</div>
