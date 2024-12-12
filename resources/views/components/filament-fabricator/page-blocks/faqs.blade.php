@aware(['page'])
<section id="section-faqs" class="py-12 lg:py-16"
    @if ($bgcolor) style="background-color: {{ $bgcolor }}" @endif>
    <div class="container">
        @if ($heading)
            <h2
                class="mb-6 text-3xl font-bold @if ($textcenter) text-center @endif text-gray-800 md:text-3xl lg:text-4xl">
                {{ $heading }}</h2>
        @endif

        @if ($description)
            <p class="@if ($textcenter) max-w-2xl lg:max-w-5xl mx-auto text-center @endif text-gray-600">
                {{ $description }}</p>
        @endif


        @if ($items)
            <div class="w-full mt-10 bg-white faq-accordion">
                <div class="hs-accordion-group">
                    {{-- <div class="hs-accordion active" id="hs-basic-heading-one">
                    <button
                        class="inline-flex items-center justify-between w-full py-3 text-sm font-semibold text-gray-800 rounded-lg hs-accordion-toggle hs-accordion-active:text-primary gap-x-3 text-start hover:text-gray-500 focus:outline-none focus:text-gray-500 disabled:opacity-50 disabled:pointer-events-none dark:hs-accordion-active:text-blue-500 dark:text-neutral-200 dark:hover:text-neutral-400 dark:focus:text-neutral-400"
                        aria-expanded="true" aria-controls="hs-basic-collapse-one">
                        Accordion #1
                        <svg class="block text-gray-600 hs-accordion-active:hidden hs-accordion-active:text-primary hs-accordion-active:group-hover:text-primary size-4 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                            <path d="M12 5v14"></path>
                        </svg>
                        <svg class="hidden text-gray-600 hs-accordion-active:block hs-accordion-active:text-primary hs-accordion-active:group-hover:text-primary size-4 group-hover:text-gray-500 dark:text-neutral-400"
                            xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                            fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                            stroke-linejoin="round">
                            <path d="M5 12h14"></path>
                        </svg>
                    </button>
                    <div id="hs-basic-collapse-one"
                        class="hs-accordion-content w-full overflow-hidden transition-[height] duration-300"
                        role="region" aria-labelledby="hs-basic-heading-one">
                        <div class="pb-4">
                            <p class="text-sm text-gray-600 dark:text-neutral-200">
                                It is hidden by default, until the collapse plugin adds the appropriate classes that we
                                use to style each element.
                            </p>
                        </div>
                    </div>
                </div> --}}

                    @foreach ($items as $item)
                        <div class="border-b border-gray-200 hs-accordion" id="hs-basic-heading-{{ $loop->index }}">
                            <button
                                class="inline-flex items-center justify-between w-full py-4 font-medium text-gray-500 rounded-lg hs-accordion-toggle hs-accordion-active:text-primary gap-x-3 text-start hover:text-gray-500 focus:outline-none focus:text-gray-500 disabled:opacity-50 disabled:pointer-events-none "
                                aria-expanded="false" aria-controls="hs-basic-collapse-{{ $loop->index }}">
                                {{ $item['title'] }}
                                <svg class="block text-gray-400 hs-accordion-active:hidden hs-accordion-active:text-primary hs-accordion-active:group-hover:text-primary size-4 group-hover:text-gray-500 dark:text-neutral-400"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                    <path d="M12 5v14"></path>
                                </svg>
                                <svg class="hidden text-gray-400 hs-accordion-active:block hs-accordion-active:text-primary hs-accordion-active:group-hover:text-primary size-4 group-hover:text-gray-500 dark:text-neutral-400"
                                    xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24"
                                    fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path d="M5 12h14"></path>
                                </svg>
                            </button>
                            <div id="hs-basic-collapse-{{ $loop->index }}"
                                class="hs-accordion-content hidden w-full overflow-hidden transition-[height] duration-300"
                                role="region" aria-labelledby="hs-basic-heading-{{ $loop->index }}">
                                <div class="pb-4">
                                    <p class="text-sm text-gray-600 dark:text-neutral-200">{{ $item['text'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
    </div>
</section>
