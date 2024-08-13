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
            <div id="accordion-flush" data-accordion="collapse" class="mt-10 faq-accordion"
                data-active-classes="bg-white dark:bg-gray-900 text-blue-600 dark:text-white"
                data-inactive-classes="text-gray-500 dark:text-gray-400">
                @foreach ($items as $item)
                    <h2 id="accordion-flush-heading-{{ $loop->index }}">
                        <button type="button"
                            class="flex items-center justify-between w-full gap-3 py-5 font-medium text-left text-gray-500 border-b border-gray-200 rtl:text-right dark:border-gray-700 dark:text-gray-400"
                            data-accordion-target="#accordion-flush-body-{{ $loop->index }}" aria-expanded="true"
                            aria-controls="accordion-flush-body-{{ $loop->index }}">
                            <span>{{ $item['title'] }}</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-flush-body-{{ $loop->index }}" class="hidden"
                        aria-labelledby="accordion-flush-heading-{{ $loop->index }}">
                        <div class="py-5 border-b border-gray-200 dark:border-gray-700">
                            <p class="mb-2 text-gray-500 dark:text-gray-400">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
