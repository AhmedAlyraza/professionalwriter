<footer class="relative z-10 py-10 bg-gray-900 lg:px-8 lg:pt-20">
    <div class="container">
        <!-- Grid -->
        <div class="grid grid-cols-1 gap-10 md:gap-2.5 lg:gap-6 md:grid-cols-4">

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100">Quick Links</h4>

                <div class="grid mt-3 space-y-3">
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="/">Home</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="/about-us">About Us</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="{{ route('service') }}">Services</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="{{ route('blog') }}">Blog</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="/faqs">Faqs</a>
                    </p>
                </div>
            </div>

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100">What We Offer</h4>

                <div class="grid mt-3 space-y-3">
                    <p><a class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="#">Categories</a></p>
                    <p><a class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="#">All Products</a></p>
                    <p><a class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="#">Featured Products</a></p>
                </div>
            </div>
            <!-- End Col -->

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100">Services</h4>

                @if ($categories)
                    <div class="grid mt-3 space-y-3">
                        @foreach ($categories as $category)
                            <p>
                                <a wire:navigate wire:key={{ $loop->index }}
                                    class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                                    href="{{ route('service.category', $category->slug) }}">{{ $category->name }}</a>
                            </p>
                        @endforeach
                    </div>
                @endif
            </div>
            <!-- End Col -->

            <div class="col-span-1">
                <h4 class="font-semibold text-gray-100">Connect with Us</h4>
                <div class="grid mt-3 space-y-3">
                    <p>
                        <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2 disabled:opacity-50 disabled:pointer-events-none focus:outline-none focus:ring-1 focus:ring-gray-600"
                            href="#" target="_blank">
                            <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16"
                                height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                            </svg> Follow us on Facebook
                        </a>
                    </p>
                    <p>
                        <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2 disabled:opacity-50 disabled:pointer-events-none focus:outline-none focus:ring-1 focus:ring-gray-600"
                            href="#" target="_blank">
                            <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16"
                                height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M15.545 6.558a9.42 9.42 0 0 1 .139 1.626c0 2.434-.87 4.492-2.384 5.885h.002C11.978 15.292 10.158 16 8 16A8 8 0 1 1 8 0a7.689 7.689 0 0 1 5.352 2.082l-2.284 2.284A4.347 4.347 0 0 0 8 3.166c-2.087 0-3.86 1.408-4.492 3.304a4.792 4.792 0 0 0 0 3.063h.003c.635 1.893 2.405 3.301 4.492 3.301 1.078 0 2.004-.276 2.722-.764h-.003a3.702 3.702 0 0 0 1.599-2.431H8v-3.08h7.545z" />
                            </svg> Follow us on Google
                        </a>
                    </p>
                    <p>
                        <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2 disabled:opacity-50 disabled:pointer-events-none focus:outline-none focus:ring-1 focus:ring-gray-600"
                            href="#" target="_blank">
                            <svg class="flex-shrink-0 w-4 h-4" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                <path
                                    d="M13.795 10.533 20.68 2h-3.073l-5.255 6.517L7.69 2H1l7.806 10.91L1.47 22h3.074l5.705-7.07L15.31 22H22l-8.205-11.467Zm-2.38 2.95L9.97 11.464 4.36 3.627h2.31l4.528 6.317 1.443 2.02 6.018 8.409h-2.31l-4.934-6.89Z" />
                            </svg>
                            Follow us on X
                        </a>
                    </p>
                    <p>
                        <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2 disabled:opacity-50 disabled:pointer-events-none focus:outline-none focus:ring-1 focus:ring-gray-600"
                            href="#" target="_blank">
                            <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16"
                                height="16" fill="currentColor" viewBox="0 0 16 16">
                                <path
                                    d="M8 0C3.58 0 0 3.58 0 8c0 3.54 2.29 6.53 5.47 7.59.4.07.55-.17.55-.38 0-.19-.01-.82-.01-1.49-2.01.37-2.53-.49-2.69-.94-.09-.23-.48-.94-.82-1.13-.28-.15-.68-.52-.01-.53.63-.01 1.08.58 1.23.82.72 1.21 1.87.87 2.33.66.07-.52.28-.87.51-1.07-1.78-.2-3.64-.89-3.64-3.95 0-.87.31-1.59.82-2.15-.08-.2-.36-1.02.08-2.12 0 0 .67-.21 2.2.82.64-.18 1.32-.27 2-.27.68 0 1.36.09 2 .27 1.53-1.04 2.2-.82 2.2-.82.44 1.1.16 1.92.08 2.12.51.56.82 1.27.82 2.15 0 3.07-1.87 3.75-3.65 3.95.29.25.54.73.54 1.48 0 1.07-.01 1.93-.01 2.2 0 .21.15.46.55.38A8.012 8.012 0 0 0 16 8c0-4.42-3.58-8-8-8z" />
                            </svg> Follow us on Github
                        </a>
                    </p>
                </div>
            </div>
            <!-- End Col -->
        </div>
        <!-- End Grid -->

        <div class="grid grid-cols-1 gap-6 mt-8 md:mt-8 md:gap-2.5 lg:gap-6 md:grid-cols-4">
            <div>
                <div class="">
                    <h4 class="mb-3 font-semibold text-gray-100 ">Website Secure</h4>
                    <img src="{{ url('storage', 'security.png') }}" class="w-auto" />
                </div>
            </div>
            <div class="hidden col-span-2 md:block"></div>
            <div>
                <div class="">
                    <h4 class="mb-4 font-semibold text-gray-100 md:mb-3">Payment Options</h4>
                    <img src="{{ url('storage', 'payment.png') }}" class="w-auto" />
                </div>
            </div>
        </div>

        <div class="flex items-center justify-center pt-4 mt-8 border-t border-gray-800">
            <p class="max-w-5xl text-sm text-center text-gray-400">© 2024 Professional Writer. All rights reserved.</p>

        </div>
    </div>
</footer>
