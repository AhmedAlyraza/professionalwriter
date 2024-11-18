<footer class="relative z-10 py-10 pb-6 bg-gray-900 lg:px-8 lg:pt-20">
    <div class="container">
        <!-- Grid -->
        <div class="grid grid-cols-1 gap-10 md:gap-2.5 lg:gap-6 md:grid-cols-3 lg:grid-cols-4">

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
                            href="/faqs">FAQs</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="/privacy-policy">Privacy Policy</a>
                    </p>
                    <p>
                        <a wire:navigate
                            class="inline-flex text-gray-400 gap-x-2 hover:text-gray-200 dark:focus:outline-none dark:focus:ring-1 dark:focus:ring-gray-600"
                            href="/terms-and-condition">Terms and Condition</a>
                    </p>
                </div>
            </div>
            <!-- End Col -->

            <div class="col-span-1 lg:col-span-2">
                <h4 class="font-semibold text-gray-100">Services</h4>

                @if ($categories)
                    <div class="grid mt-3 lg:grid-cols-2 gap-y-3">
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
                    @if ($settings['site']['social']['facebook'])
                        <p>
                            <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2"
                                href="{{ $settings['site']['social']['facebook'] }}" target="_blank">
                                <svg class="flex-shrink-0 w-4 h-4" xmlns="http://www.w3.org/2000/svg" width="16"
                                    height="16" fill="currentColor" viewBox="0 0 16 16">
                                    <path
                                        d="M16 8.049c0-4.446-3.582-8.05-8-8.05C3.58 0-.002 3.603-.002 8.05c0 4.017 2.926 7.347 6.75 7.951v-5.625h-2.03V8.05H6.75V6.275c0-2.017 1.195-3.131 3.022-3.131.876 0 1.791.157 1.791.157v1.98h-1.009c-.993 0-1.303.621-1.303 1.258v1.51h2.218l-.354 2.326H9.25V16c3.824-.604 6.75-3.934 6.75-7.951z" />
                                </svg> Follow us on Facebook
                            </a>
                        </p>
                    @endif
                    @if ($settings['site']['social']['instagram'])
                        <p>
                            <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2"
                                href="{{ $settings['site']['social']['instagram'] }}" target="_blank">
                                <svg class="flex-shrink-0 w-5 h-5 " aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="18" height="18" fill="none"
                                    viewBox="0 0 24 24">
                                    <path fill="currentColor" fill-rule="evenodd"
                                        d="M3 8a5 5 0 0 1 5-5h8a5 5 0 0 1 5 5v8a5 5 0 0 1-5 5H8a5 5 0 0 1-5-5V8Zm5-3a3 3 0 0 0-3 3v8a3 3 0 0 0 3 3h8a3 3 0 0 0 3-3V8a3 3 0 0 0-3-3H8Zm7.597 2.214a1 1 0 0 1 1-1h.01a1 1 0 1 1 0 2h-.01a1 1 0 0 1-1-1ZM12 9a3 3 0 1 0 0 6 3 3 0 0 0 0-6Zm-5 3a5 5 0 1 1 10 0 5 5 0 0 1-10 0Z"
                                        clip-rule="evenodd" />
                                </svg>

                                Follow us on Instagram
                            </a>
                        </p>
                    @endif
                    @if ($settings['site']['social']['x'])
                        <p>
                            <a class="inline-flex items-center justify-center lg:pl-[2px] text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2"
                                href="{{ $settings['site']['social']['x'] }}" target="_blank">
                                <svg class="flex-shrink-0 w-4 h-4 lg:mr-[2px]" aria-hidden="true"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" fill="currentColor"
                                    viewBox="0 0 24 24">
                                    <path
                                        d="M13.795 10.533 20.68 2h-3.073l-5.255 6.517L7.69 2H1l7.806 10.91L1.47 22h3.074l5.705-7.07L15.31 22H22l-8.205-11.467Zm-2.38 2.95L9.97 11.464 4.36 3.627h2.31l4.528 6.317 1.443 2.02 6.018 8.409h-2.31l-4.934-6.89Z" />
                                </svg>
                                Follow us on X
                            </a>
                        </p>
                    @endif
                    @if ($settings['site']['social']['linkedin'])
                        <p>
                            <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2"
                                href="{{ $settings['site']['social']['linkedin'] }}" target="_blank">
                                <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="18" height="18" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M12.51 8.796v1.697a3.738 3.738 0 0 1 3.288-1.684c3.455 0 4.202 2.16 4.202 4.97V19.5h-3.2v-5.072c0-1.21-.244-2.766-2.128-2.766-1.827 0-2.139 1.317-2.139 2.676V19.5h-3.19V8.796h3.168ZM7.2 6.106a1.61 1.61 0 0 1-.988 1.483 1.595 1.595 0 0 1-1.743-.348A1.607 1.607 0 0 1 5.6 4.5a1.601 1.601 0 0 1 1.6 1.606Z"
                                        clip-rule="evenodd" />
                                    <path d="M7.2 8.809H4V19.5h3.2V8.809Z" />
                                </svg>
                                Follow us on LinkedIn
                            </a>
                        </p>
                    @endif
                    @if ($settings['site']['social']['youtube'])
                        <p>
                            <a class="inline-flex items-center justify-center text-sm font-semibold text-gray-400 border border-transparent rounded-lg hover:text-gray-200 gap-x-2"
                                href="{{ $settings['site']['social']['youtube'] }}" target="_blank">
                                <svg class="flex-shrink-0 w-5 h-5" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                                    width="24" height="24" fill="currentColor" viewBox="0 0 24 24">
                                    <path fill-rule="evenodd"
                                        d="M21.7 8.037a4.26 4.26 0 0 0-.789-1.964 2.84 2.84 0 0 0-1.984-.839c-2.767-.2-6.926-.2-6.926-.2s-4.157 0-6.928.2a2.836 2.836 0 0 0-1.983.839 4.225 4.225 0 0 0-.79 1.965 30.146 30.146 0 0 0-.2 3.206v1.5a30.12 30.12 0 0 0 .2 3.206c.094.712.364 1.39.784 1.972.604.536 1.38.837 2.187.848 1.583.151 6.731.2 6.731.2s4.161 0 6.928-.2a2.844 2.844 0 0 0 1.985-.84 4.27 4.27 0 0 0 .787-1.965 30.12 30.12 0 0 0 .2-3.206v-1.516a30.672 30.672 0 0 0-.202-3.206Zm-11.692 6.554v-5.62l5.4 2.819-5.4 2.801Z"
                                        clip-rule="evenodd" />
                                </svg>

                                Connect us on YouTube
                            </a>
                        </p>
                    @endif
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

        <div class="pt-6 mt-8 text-sm leading-6 text-center text-gray-400 border-t border-gray-800">
            @if ($settings['site']['footer']['disclaimer'])
                {!! $settings['site']['footer']['disclaimer'] !!}
            @else
                <p class="max-w-5xl mx-auto text-sm text-center text-gray-400">
                    © {{ date('Y') }} Professional Writer. All rights reserved.
                </p>
            @endif
        </div>
    </div>
</footer>
