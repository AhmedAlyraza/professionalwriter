@aware(['page', 'text'])

@if ($text)
    <section id="section-content" class="py-8 md:py-12">
        <div class="container">
            {!! \Illuminate\Support\Str::markdown($text) !!}
        </div>
    </section>
@endif
