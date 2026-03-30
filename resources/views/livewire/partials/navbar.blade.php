<header
    class="sticky top-0 z-50 flex flex-wrap w-full py-2 text-base bg-white shadow-lg lg:justify-start lg:flex-nowrap lg:py-0 dark:bg-gray-800">
    <nav class="container w-full px-4 lg:px-4" aria-label="Global">
        <div class="relative lg:flex lg:items-center lg:justify-between">
            <div class="flex items-center justify-between">
                <a wire:navigate
                    class="flex-none font-semibold lg:py-2 dark:text-white dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                    href="/" aria-label="Brand">
                    <img src="{{ url('storage', 'pw-logo.png') }}" width="64" height="64" alt="Logo"
                        class="object-cover cursor-pointer size-16 max-h-16"></a>
                <div class="lg:hidden">
                    <button type="button"
                        class="flex items-center justify-center text-sm font-semibold text-gray-800 border border-gray-200 rounded-lg hs-collapse-toggle w-9 h-9 hover:bg-gray-100 disabled:opacity-50 disabled:pointer-events-none dark:text-white dark:border-gray-700 dark:hover:bg-gray-700 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                        data-hs-collapse="#navbar-collapse-with-animation"
                        aria-controls="navbar-collapse-with-animation" aria-label="Toggle navigation">
                        <svg class="flex-shrink-0 w-4 h-4 hs-collapse-open:hidden" xmlns="http://www.w3.org/2000/svg"
                            width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                            <line x1="3" x2="21" y1="6" y2="6" />
                            <line x1="3" x2="21" y1="12" y2="12" />
                            <line x1="3" x2="21" y1="18" y2="18" />
                        </svg>
                        <svg class="flex-shrink-0 hidden w-4 h-4 hs-collapse-open:block"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M18 6 6 18" />
                            <path d="m6 6 12 12" />
                        </svg>
                    </button>
                </div>
            </div>

            <div id="navbar-collapse-with-animation"
                class="hidden overflow-hidden transition-all duration-300 hs-collapse basis-full grow lg:block">
                <div
                    class="overflow-hidden overflow-y-auto max-h-[75vh] [&::-webkit-scrollbar]:w-2 [&::-webkit-scrollbar-thumb]:rounded-full [&::-webkit-scrollbar-track]:bg-gray-100 [&::-webkit-scrollbar-thumb]:bg-gray-300 dark:[&::-webkit-scrollbar-track]:bg-slate-700 dark:[&::-webkit-scrollbar-thumb]:bg-slate-500">
                    <div
                        class="flex flex-col mt-5 divide-y divide-gray-200 gap-x-0 divide-dashed lg:flex-row lg:items-center lg:justify-end lg:gap-x-6 lg:mt-0 lg:ps-7 lg:divide-y-0 lg:divide-solid dark:divide-gray-700">

                        <a wire:navigate
                            class=" font-medium lg:px-2 {{ request()->is('/') ? 'text-primary' : 'text-gray-500' }} py-3 lg:py-6 transition-all hover:text-primary"
                            href="/" aria-current="page">Home</a>

                        <a wire:navigate
                            class="font-medium lg:px-2 {{ request()->is('about-us') ? 'text-primary' : 'text-gray-500' }} py-3 lg:py-6 transition-all hover:text-primary"
                            href="/about-us" aria-current="page">About Us</a>


                        <!-- Mega Menu -->
                        <div
                            class="hs-dropdown [--strategy:static] lg:[--strategy:absolute] [--adaptive:none] py-3 lg:py-6">
                            <button id="hs-header-base-mega-menu-fullwidth" type="button"
                                class="flex items-center w-full hs-dropdown-toggle focus:outline-none dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                                aria-haspopup="menu" aria-expanded="false" aria-label="Mega Menu">
                                Solutions
                                <svg class="duration-300 hs-dropdown-open:-rotate-180 lg:hs-dropdown-open:rotate-0 shrink-0 size-4 ms-auto md:ms-1"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="m6 9 6 6 6-6" />
                                </svg>
                            </button>

                            <div class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] md:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 relative w-full min-w-60 hidden z-10 top-full start-0 before:absolute before:-top-5 before:start-0 before:w-full before:h-5"
                                role="menu" aria-orientation="vertical"
                                aria-labelledby="hs-header-base-mega-menu-fullwidth">
                                <div class="bg-white lg:shadow-xl lg:rounded-b-lg lg:border-t lg:border-t-gray-200">
                                    <!-- Grid -->
                                    <div
                                        class="grid grid-cols-1 py-2 divide-y divide-gray-200 md:gap-4 lg:gap-6 lg:p-6 md:grid-cols-2 lg:grid-cols-5 md:divide-none">
                                        @if ($categories)
                                            @foreach ($categories as $category)
                                                @if (count($category->services) > 0)
                                                    <div class="py-2.5 pr-4 lg:p-0">
                                                        <div
                                                            class="mb-2 text-sm font-bold text-gray-700 uppercase lg:border-b lg:mb-1 lg:pb-1">
                                                            {{ $category->name }}
                                                        </div>
                                                        @if ($category->services)
                                                            <div class="mt-2 space-y-2">
                                                                @foreach ($category->services as $service)
                                                                    <!-- Link -->
                                                                    <a class="flex rounded-lg group gap-x-2 hover:text-primary dark:text-neutral-200 dark:hover:bg-neutral-700 dark:focus:bg-neutral-700"
                                                                        wire:navigate
                                                                        href="{{ route('service.detail', ['category_slug' => $service->category->slug, 'slug' => $service->slug]) }}">
                                                                        <svg class="mt-1 text-gray-500 group-hover:text-primary shrink-0 size-3 dark:text-neutral-200"
                                                                            xmlns="http://www.w3.org/2000/svg"
                                                                            width="24" height="24"
                                                                            viewBox="0 0 24 24" fill="none"
                                                                            stroke="currentColor" stroke-width="2"
                                                                            stroke-linecap="round"
                                                                            stroke-linejoin="round">
                                                                            <path
                                                                                d="M2 3h6a4 4 0 0 1 4 4v14a3 3 0 0 0-3-3H2z" />
                                                                            <path
                                                                                d="M22 3h-6a4 4 0 0 0-4 4v14a3 3 0 0 1 3-3h7z" />
                                                                        </svg>
                                                                        <div class="grow">
                                                                            <p
                                                                                class="text-[0.8rem] leading-5 text-gray-600 group-hover:text-primary dark:text-neutral-200">
                                                                                {{ $service->title }}</p>
                                                                        </div>
                                                                    </a>
                                                                @endforeach
                                                            </div>
                                                        @endif
                                                    </div>
                                                @endif
                                            @endforeach
                                        @endif
                                    </div>
                                    <div class="justify-end pb-2 pr-2 lg:flex lg:pb-6 lg:pr-6">
                                        <a wire:navigate href="{{ route('service') }}"
                                            class="flex items-center font-medium text-primary">View All
                                            Solutions
                                            <svg class="w-5 h-5 text-primary dark:text-white" aria-hidden="true"
                                                xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                                fill="none" viewBox="0 0 24 24">
                                                <path stroke="currentColor" stroke-linecap="round"
                                                    stroke-linejoin="round" stroke-width="2"
                                                    d="m7 16 4-4-4-4m6 8 4-4-4-4" />
                                            </svg>

                                        </a>
                                    </div>
                                    <!-- End Grid -->
                                </div>
                            </div>
                        </div>
                        <!-- End Mega Menu -->


                        <a wire:navigate
                            class="font-medium lg:px-2 {{ request()->is('blog') ? 'text-primary' : 'text-gray-500' }} py-3 lg:py-6 transition-all hover:text-primary dark:text-blue-500 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="{{ route('blog') }}" aria-current="page">Blog</a>

                        <a wire:navigate
                            class="font-medium lg:px-2 {{ request()->is('contact') ? 'text-primary' : 'text-gray-500' }} py-3 lg:py-6 transition-all hover:text-primary dark:text-blue-500 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="{{ route('contact') }}" aria-current="page">Contact</a>

                        <div class="flex flex-wrap items-center gap-4 py-3 lg:py-0">

                            <a wire:navigate
                                class="w-fit lg:mb-0 py-2.5 px-4 inline-flex items-center gap-x-1 text-sm font-medium rounded-lg border border-transparent transition-all bg-primary text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                                href="{{ route('order') }}">

                                Order Now
                            </a>

                            @guest
                                <a wire:navigate
                                    class="w-fit py-2.5 px-4 inline-flex items-center gap-x-1 text-sm font-medium rounded-lg border border-transparent bg-primary text-white hover:bg-blue-700 disabled:opacity-50 disabled:pointer-events-none dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                                    href="{{ route('login') }}">
                                    My Account
                                </a>
                            @endguest
                        </div>

                        @auth
                            <div
                                class="hs-dropdown [--strategy:static] lg:[--strategy:fixed] [--adaptive:none] lg:[--trigger:hover] py-3 lg:py-6">
                                <button type="button"
                                    class="flex items-center w-full font-medium text-gray-500 transition-all hover:text-primary dark:text-gray-400 dark:hover:text-gray-500">
                                    {{ auth()->user()->name }}
                                    <svg class="w-4 h-4 ms-auto md:ms-2" xmlns="http://www.w3.org/2000/svg"
                                        width="24" height="24" viewBox="0 0 24 24" fill="none"
                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path d="m6 9 6 6 6-6" />
                                    </svg>
                                </button>

                                <div
                                    class="hs-dropdown-menu transition-[opacity,margin] duration-[0.1ms] lg:duration-[150ms] hs-dropdown-open:opacity-100 opacity-0 lg:w-48 hidden z-10 bg-white divide-y divide-gray-200 gap-x-0 divide-dashed lg:shadow-lg rounded-lg p-2 dark:bg-gray-800 lg:dark:border dark:border-gray-700 dark:divide-gray-700 before:absolute top-full lg:border before:-top-5 before:start-0 before:w-full before:h-5">
                                    <a wire:navigate
                                        class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 transition-all hover:text-primary hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                                        href="{{ route('my-orders') }}">
                                        My Orders
                                    </a>

                                    <a class="flex items-center gap-x-3.5 py-2 px-3 rounded-lg text-sm text-gray-800 transition-all hover:text-primary hover:bg-gray-100 focus:ring-2 focus:ring-blue-500 dark:text-gray-400 dark:hover:bg-gray-700 dark:hover:text-gray-300 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                                        href="/logout">
                                        Logout
                                    </a>
                                </div>
                            </div>
                        @endauth

                    </div>
                </div>
            </div>
        </div>
    </nav>
</header>
