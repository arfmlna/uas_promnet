<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="icon" href="/web_image/umtas.png" type="image/png">
    <x-title>
        @if ($title->isEmpty())
            not found
        @else
            {{ $title }}
        @endif
    </x-title>
    @vite(['resources/css/app.css','resources/js/app.js'])
</head>
<body>
    @include('sweetalert::alert')
    {{$slot}}
</body>
</html>