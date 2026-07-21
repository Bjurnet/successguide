@props([
    'title',
    'width',
    'height',
    'scale' => 2,
])

@php
    $outputWidth = $width * $scale;
    $outputHeight = $height * $scale;
@endphp

<!DOCTYPE html>
<html lang="en">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="robots" content="noindex, nofollow">
        <title>{{ $title }}</title>

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700;800&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400;1,8..60,500&display=swap" rel="stylesheet">

        <style>
            html,
            body {
                width: {{ $outputWidth }}px;
                height: {{ $outputHeight }}px;
                margin: 0;
                overflow: hidden;
            }

            body {
                background: #ffffff;
                color: #0e1e2b;
                font-family: 'Libre Franklin', sans-serif;
            }

            .amazon-a-plus-canvas {
                width: {{ $width }}px;
                height: {{ $height }}px;
                overflow: hidden;
                zoom: {{ $scale }};
            }
        </style>
    </head>
    <body>
        <main class="amazon-a-plus-canvas">
            {{ $slot }}
        </main>
    </body>
</html>
