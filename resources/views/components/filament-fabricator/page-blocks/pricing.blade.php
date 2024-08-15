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
    </div>
</section>
