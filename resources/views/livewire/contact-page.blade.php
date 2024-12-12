<div>
    <div class="py-12 mx-auto lg:pt-24 lg:pb-20">
        <div class="container">
            <h2 class="mb-8 text-3xl font-bold text-center text-gray-800 md:text-3xl lg:text-6xl">
                Contact Us</h2>

            <p class="mx-auto text-lg text-center text-gray-700 md:max-w-3xl md:text-2xl">Feel free to contact us in any
                convenient way
                to get
                instant assistance
                with any questions</p>

            <div class="flex flex-wrap justify-center mt-6 space-y-6 md:mt-12 md:space-y-0">
                <div
                    class="flex flex-col items-center p-4 text-center lg:items-start lg:flex-row md:w-1/3 lg:text-start">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-16 h-16 mb-4 text-white rounded-full lg:mb-0 bg-primary">
                        <x-heroicon-c-map-pin class="size-8" />
                    </div>
                    <div class="flex-grow lg:pl-6">
                        <h2 class="mb-2 text-xl font-bold text-gray-700">Address</h2>
                        <p class="text-base leading-relaxed">298 Alum Rock Rd, Alum Rock, Birmingham B8 3DD, UK</p>
                    </div>
                </div>
                <div
                    class="flex flex-col items-center p-4 text-center lg:items-start lg:flex-row md:w-1/3 lg:text-start">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-16 h-16 mb-4 text-white rounded-full lg:mb-0 bg-primary">
                        <x-heroicon-c-chat-bubble-bottom-center-text class="size-8" />
                    </div>
                    <div class="flex-grow lg:pl-6">
                        <h2 class="mb-2 text-xl font-bold text-gray-700">Message us</h2>
                        {{-- <div class="flex">

                        </div> --}}
                        <p class="text-base leading-relaxed">Live Chat or WhatsApp</p>
                        <p class="text-base leading-relaxed">+44 74 6356 3167</p>
                    </div>
                </div>
                <div
                    class="flex flex-col items-center p-4 text-center lg:items-start lg:flex-row md:w-1/3 lg:text-start">
                    <div
                        class="inline-flex items-center justify-center flex-shrink-0 w-16 h-16 mb-4 text-white rounded-full lg:mb-0 bg-primary">
                        <x-heroicon-s-envelope class="size-8" />
                    </div>
                    <div class="flex-grow lg:pl-6">
                        <h2 class="mb-2 text-xl font-bold text-gray-700">Or email at</h2>
                        <a href="mailto:care@professionalwriter.co.uk"
                            class="text-base leading-relaxed text-primary">care@professionalwriter.co.uk</a>
                    </div>
                </div>
            </div>
        </div>
    </div>



    <section class="relative text-gray-600 body-font bg-slate-50">
        <div class="container flex flex-col flex-wrap px-5 py-12 mx-auto lg:py-16 lg:flex-row sm:flex-nowrap">
            <div
                class="relative flex items-end justify-start w-full h-40 p-10 overflow-hidden rounded-lg md:h-52 lg:h-auto lg:w-7/12 sm:mr-10">
                <iframe width="100%" height="100%" class="absolute inset-0" frameborder="0" title="map"
                    marginheight="0" marginwidth="0" scrolling="no"
                    src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d2429.479158814859!2d-1.8466813000000002!3d52.4885655!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x4870bb1103b5b789%3A0x844fa0155156fe8!2s298%20Alum%20Rock%20Rd%2C%20Alum%20Rock%2C%20Birmingham%20B8%203DD%2C%20UK!5e0!3m2!1sen!2s!4v1732016041183!5m2!1sen!2s"
                    style=""></iframe>
            </div>
            <div
                class="flex flex-col w-full p-8 mt-8 bg-white rounded-lg shadow-xl md:p-12 md:ml-auto lg:mt-0 lg:w-5/12">
                <h2 class="mb-3 text-3xl font-semibold text-gray-800 md:text-3xl">Let us know your inquiry</h2>
                <p class="mb-5 leading-relaxed text-gray-600">You can always contact us directly.
                </p>
                <form wire:submit="contactform">
                    <div class="relative mb-4">
                        <label for="name" class="text-sm leading-7 text-gray-600">Full Name <span
                                class="text-red-700">*</span></label>
                        <input type="text" id="name" name="name" wire:model="name"
                            class="w-full px-3 py-1 text-base leading-8 text-gray-700 transition-colors duration-200 ease-in-out bg-white border border-gray-300 rounded outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        <div>
                            @error('name')
                                <span class="text-xs text-red-700 error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="relative mb-4">
                        <label for="email" class="text-sm leading-7 text-gray-600">Email <span
                                class="text-red-700">*</span></label>
                        <input type="email" id="email" name="email" wire:model="email"
                            class="w-full px-3 py-1 text-base leading-8 text-gray-700 transition-colors duration-200 ease-in-out bg-white border border-gray-300 rounded outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                        <div>
                            @error('email')
                                <span class="text-xs text-red-700 error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <div class="relative mb-4">
                        <label for="phone" class="text-sm leading-7 text-gray-600">Phone Number</label>
                        <input type="tel" id="phone" name="phone" wire:model="phone"
                            class="w-full px-3 py-1 text-base leading-8 text-gray-700 transition-colors duration-200 ease-in-out bg-white border border-gray-300 rounded outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </div>
                    <div class="relative mb-4">
                        <label for="subject" class="text-sm leading-7 text-gray-600">Subject</label>
                        <input type="text" id="subject" name="subject" wire:model="subject"
                            class="w-full px-3 py-1 text-base leading-8 text-gray-700 transition-colors duration-200 ease-in-out bg-white border border-gray-300 rounded outline-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200">
                    </div>
                    <div class="relative mb-4">
                        <label for="message" class="text-sm leading-7 text-gray-600">Message <span
                                class="text-red-700">*</span></label>
                        <textarea id="message" name="message" wire:model="content"
                            class="w-full h-32 px-3 py-1 text-base leading-6 text-gray-700 transition-colors duration-200 ease-in-out bg-white border border-gray-300 rounded outline-none resize-none focus:border-blue-500 focus:ring-2 focus:ring-blue-200"></textarea>
                        <div>
                            @error('content')
                                <span class="text-xs text-red-700 error">{{ $message }}</span>
                            @enderror
                        </div>
                    </div>
                    <button type="submit" wire:loading.attr="disabled"
                        class="w-full px-6 py-2 text-lg font-medium text-white border-0 rounded-lg bg-primary focus:outline-none hover:bg-blue-600 disabled:bg-blue-500 disabled:cursor-not-allowed">

                        <span wire:loading.remove>Send</span>
                        <span wire:loading><svg aria-hidden="true" role="status"
                                class="inline w-4 h-4 text-gray-200 me-3 animate-spin dark:text-gray-600"
                                viewBox="0 0 100 101" fill="none" xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M100 50.5908C100 78.2051 77.6142 100.591 50 100.591C22.3858 100.591 0 78.2051 0 50.5908C0 22.9766 22.3858 0.59082 50 0.59082C77.6142 0.59082 100 22.9766 100 50.5908ZM9.08144 50.5908C9.08144 73.1895 27.4013 91.5094 50 91.5094C72.5987 91.5094 90.9186 73.1895 90.9186 50.5908C90.9186 27.9921 72.5987 9.67226 50 9.67226C27.4013 9.67226 9.08144 27.9921 9.08144 50.5908Z"
                                    fill="currentColor" />
                                <path
                                    d="M93.9676 39.0409C96.393 38.4038 97.8624 35.9116 97.0079 33.5539C95.2932 28.8227 92.871 24.3692 89.8167 20.348C85.8452 15.1192 80.8826 10.7238 75.2124 7.41289C69.5422 4.10194 63.2754 1.94025 56.7698 1.05124C51.7666 0.367541 46.6976 0.446843 41.7345 1.27873C39.2613 1.69328 37.813 4.19778 38.4501 6.62326C39.0873 9.04874 41.5694 10.4717 44.0505 10.1071C47.8511 9.54855 51.7191 9.52689 55.5402 10.0491C60.8642 10.7766 65.9928 12.5457 70.6331 15.2552C75.2735 17.9648 79.3347 21.5619 82.5849 25.841C84.9175 28.9121 86.7997 32.2913 88.1811 35.8758C89.083 38.2158 91.5421 39.6781 93.9676 39.0409Z"
                                    fill="#1C64F2" />
                            </svg> Processing...</span>
                    </button>

                    @if (session('success'))
                        <div class="p-4 mt-4 text-sm text-green-500 border border-green-500 rounded-lg bg-green-50"
                            role="alert">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if (session('error'))
                        <div class="p-4 mb-4 text-sm text-red-500 bg-red-100 border border-red-500 rounded-lg"
                            role="alert">
                            {{ session('error') }}
                        </div>
                    @endif
                </form>
            </div>
        </div>
    </section>
</div
