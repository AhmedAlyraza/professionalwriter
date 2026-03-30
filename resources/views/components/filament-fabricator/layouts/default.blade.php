@props(['page'])

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->meta_title ? $page->meta_title : $page->title }} - Professional Writer UK</title>
    <meta name="description" content="{{ $page->meta_description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="stylesheet" href="{{ asset('dist/jquery.floating-social-share.min.css') }}" media="print"
        onload="this.onload=null;this.media='all';">
    @livewireStyles

    @if (setting('site.header.script'))
        <?php echo setting('site.header.script'); ?>
    @endif
</head>

<body class="bg-white dark:bg-slate-700 page-{{ $page->slug == '/' ? 'home' : $page->slug }}">
    @livewire('partials.navbar')
    <main>
        {{ $slot }}

        <x-filament-fabricator::page-blocks :blocks="$page->blocks" />
    </main>

    @livewire('partials.footer')
    @livewireScripts
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script type="text/javascript" src="https://ajax.googleapis.com/ajax/libs/jquery/3.7.1/jquery.min.js"></script>
    <script type="text/javascript" src="{{ asset('dist/jquery.floating-social-share.min.js') }}"></script>
    <x-livewire-alert::scripts />

    <!--Start of Proprofs Script-->
    <script>
        var existingScript = document.querySelector(
            'script[src="http://s01.live2support.com/dashboardv2/chatwindow/"]'
        );
        if (existingScript) {
            existingScript.remove();
        }
        (function() {
            var pp = document.createElement('script'),
                ppr = document.getElementsByTagName('script')[0];
            stid = 'NXVWNVJhSzFNaTJ2bjZ0QzRmRkJFUT09';
            pp.type = 'text/javascript';
            pp.async = true;
            pp.src = ('https:' == document.location.protocol ? 'https://' : 'http://') +
                's01.live2support.com/dashboardv2/chatwindow/';
            ppr.parentNode.insertBefore(pp, ppr);
        })();
    </script>
    <!--End of Proprofs Script-->

    @if (setting('site.social.whatsapp'))
        <a href="{{ setting('site.social.whatsapp') }}"
            class="social-whatsapp-float fixed right-[4%] lg:right-[2%] bottom-24 lg:bottom-28 p-2 rounded-full bg-[#25d366] z-10 shadow-2xl">
            <svg class="text-white w-9 h-9 lg:w-12 lg:h-12 " aria-hidden="true" xmlns="http://www.w3.org/2000/svg"
                width="24" height="24" fill="none" viewBox="0 0 24 24">
                <path fill="currentColor" fill-rule="evenodd"
                    d="M12 4a8 8 0 0 0-6.895 12.06l.569.718-.697 2.359 2.32-.648.379.243A8 8 0 1 0 12 4ZM2 12C2 6.477 6.477 2 12 2s10 4.477 10 10-4.477 10-10 10a9.96 9.96 0 0 1-5.016-1.347l-4.948 1.382 1.426-4.829-.006-.007-.033-.055A9.958 9.958 0 0 1 2 12Z"
                    clip-rule="evenodd" />
                <path fill="currentColor"
                    d="M16.735 13.492c-.038-.018-1.497-.736-1.756-.83a1.008 1.008 0 0 0-.34-.075c-.196 0-.362.098-.49.291-.146.217-.587.732-.723.886-.018.02-.042.045-.057.045-.013 0-.239-.093-.307-.123-1.564-.68-2.751-2.313-2.914-2.589-.023-.04-.024-.057-.024-.057.005-.021.058-.074.085-.101.08-.079.166-.182.249-.283l.117-.14c.121-.14.175-.25.237-.375l.033-.066a.68.68 0 0 0-.02-.64c-.034-.069-.65-1.555-.715-1.711-.158-.377-.366-.552-.655-.552-.027 0 0 0-.112.005-.137.005-.883.104-1.213.311-.35.22-.94.924-.94 2.16 0 1.112.705 2.162 1.008 2.561l.041.06c1.161 1.695 2.608 2.951 4.074 3.537 1.412.564 2.081.63 2.461.63.16 0 .288-.013.4-.024l.072-.007c.488-.043 1.56-.599 1.804-1.276.192-.534.243-1.117.115-1.329-.088-.144-.239-.216-.43-.308Z" />
            </svg>
        </a>
    @endif
</body>

</html>
