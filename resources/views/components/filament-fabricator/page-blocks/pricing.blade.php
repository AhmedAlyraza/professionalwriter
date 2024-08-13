@aware(['page'])


<section id="section-pricing" class="py-12 lg:py-16"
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

        <div class="w-full px-2 mx-auto mt-8 overflow-auto lg:w-7/12">
            <livewire:pricing-section />
        </div>

        <div class="mt-8 text-center">
            <a wire:navigate href="{{ route('checkout') }}"
                class="inline-flex items-center justify-center px-5 py-3 text-base font-medium text-center text-white transition-all bg-blue-700 rounded-lg hover:bg-blue-800 focus:ring-4 focus:ring-blue-300 dark:focus:ring-blue-900">
                Order Now
                <svg class="w-3.5 h-3.5 ms-2 rtl:rotate-180" aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                    fill="none" viewBox="0 0 14 10">
                    <path stroke="currentColor" stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M1 5h12m0 0L9 1m4 4L9 9" />
                </svg>
            </a>
        </div>
    </div>
</section>
