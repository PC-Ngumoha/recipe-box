@props([
    'title' => null
])

<!DOCTYPE html>
<html lang='en'>
    <head>
        <meta charset='utf-8'>
        <meta name='viewport' content='width=device-width, initial-scale=1'>

        <title>
            @if ($title)
                {{ $title }} - {{ config('app.name') }}
            @else
                {{ config('app.name', 'Recipe Box')}}
            @endif
        </title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Fraunces:ital,opsz,wght@0,9..144,100..900;1,9..144,100..900&family=Inter:ital,opsz,wght@0,14..32,100..900;1,14..32,100..900&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="bg-cream font-text text-ink">
        <x-nav />
        <main class="max-w-350 p-2 mx-auto">
            {{ $slot }}
        </main>
        <x-footer />
    </body>
</html>