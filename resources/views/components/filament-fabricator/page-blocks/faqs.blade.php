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
            <div class="mt-10" id="accordion-collapse" data-accordion="collapse">
                @foreach ($items as $item)
                    <h2 id="accordion-collapse-heading-{{ $loop->index }}" wire:key={{ $loop->index }}>
                        <button type="button"
                            class="flex aria-expanded:text-blue-600 items-center justify-between w-full gap-3 p-5 font-medium text-gray-500 border border-gray-200 rtl:text-right @if ($loop->index == 0) rounded-t-xl @endif @if ($loop->last) border-b-1 @else border-b-0 @endif  dark:focus:ring-gray-800 dark:border-gray-700 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-800"
                            data-accordion-target="#accordion-collapse-body-{{ $loop->index }}" aria-expanded="true"
                            aria-controls="accordion-collapse-body-{{ $loop->index }}">
                            <span>{{ $item['title'] }}</span>
                            <svg data-accordion-icon class="w-3 h-3 rotate-180 shrink-0" aria-hidden="true"
                                xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 10 6">
                                <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round"
                                    stroke-width="2" d="M9 5 5 1 1 5" />
                            </svg>
                        </button>
                    </h2>
                    <div id="accordion-collapse-body-{{ $loop->index }}" class="hidden"
                        aria-labelledby="accordion-collapse-heading-{{ $loop->index }}">
                        <div
                            class="p-5 border @if ($loop->last) border-t-0 border-b-1 rounded-b-xl @else border-b-0 @endif border-gray-200 dark:border-gray-700 dark:bg-gray-900">
                            <p class="text-gray-500 dark:text-gray-400">{{ $item['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
</section>
