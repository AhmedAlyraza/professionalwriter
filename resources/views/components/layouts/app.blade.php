<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>{{ $title ?? 'Professional Writer' }} - Professional Writer</title>
    <meta name="description" content="{{ $description ?? '' }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    @livewireStyles
</head>

<body class="bg-white dark:bg-slate-700">
    @livewire('partials.navbar')
    <main>
        {{ $slot }}
    </main>

    @livewire('partials.footer')
    @livewireScripts
    <script src="//cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <x-livewire-alert::scripts />

    <!--Start of Tawk.to Script-->
    {{-- <script async="" src="https://embed.tawk.to/66d57383ea492f34bc0ca917/1i6osmel4" charset="UTF-8" crossorigin="*">
    </script> --}}
    <!--End of Tawk.to Script-->
</body>

</html>
