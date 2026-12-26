@props(['title' => null, 'bodyClass' => ''])
{{-- The outermost page. The site, admin and sign-in layouts all use it. --}}
<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title ? "$title - ".config('site.name') : config('site.name') }}</title>
    <link rel="icon" href="{{ image_url(config('site.favicon')) }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>:root { @foreach (config('site.colors') as $name => $color) --color-{{ $name }}: {{ $color }}; @endforeach }</style>
</head>
<body class="{{ $bodyClass }} font-sans text-gray-900 antialiased">
    {{ $slot }}
</body>
</html>
