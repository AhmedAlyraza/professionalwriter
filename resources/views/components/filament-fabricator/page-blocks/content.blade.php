@aware(['page', 'text'])

@if ($text)
    <section id="section-content" class="py-8 md:py-12">
        <div class="container">
            @if ($text)
                {!! tiptap_converter()->asHTML($text) !!}
            @endif
        </div>
    </section>
@endif
