@props(['page'])
{{-- <x-filament-fabricator::layouts.base :title="$page->title">
    Header Here

    <x-filament-fabricator::page-blocks :blocks="$page->blocks" />

     Footer Here
</x-filament-fabricator::layouts.base> --}}

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ $page->meta_title ? $page->meta_title : $page->title }} - Professional Writer</title>
    <meta name="description" content="{{ $page->meta_description }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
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
            stid = 'YXdNZm5QdzM1T1NOU1phd3g3SzVjdz09';
            pp.type = 'text/javascript';
            pp.async = true;
            pp.src = ('https:' == document.location.protocol ? 'https://' : 'http://') +
                's01.live2support.com/dashboardv2/chatwindow/';
            ppr.parentNode.insertBefore(pp, ppr);
        })();
    </script>
    <!--End of Proprofs Script-->
</body>

</html>
