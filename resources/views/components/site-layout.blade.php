@props([
    'title' => 'The Success Guide',
    'description' => 'A practical roadmap for peak performance, leadership excellence, and building a trust-based culture by Edward Bjurstrom.',
    'canonical' => url()->current(),
    'openGraphType' => 'website',
    'author' => 'Edward Bjurstrom',
    'socialImage' => null,
    'socialImageAlt' => null,
    'bookAuthor' => null,
    'profileFirstName' => null,
    'profileLastName' => null,
])

@php
    $image = $socialImage ?? asset('images/the-success-guide-og.png');
    $imageAlt = $socialImage ? ($socialImageAlt ?: $title) : 'The Success Guide by Edward Bjurstrom — master the human side of success';
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" prefix="og: https://ogp.me/ns# book: https://ogp.me/ns/book# profile: https://ogp.me/ns/profile# article: https://ogp.me/ns/article#">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $description }}">
        <meta name="author" content="{{ $author }}">
        <meta name="robots" content="index, follow">
        <meta name="theme-color" content="#0e1e2b">

        <title>{{ $title }}</title>

        <link rel="icon" href="{{ asset('favicon.ico') }}" sizes="32x32">
        <link rel="icon" href="{{ asset('icon.svg') }}" type="image/svg+xml">
        <link rel="apple-touch-icon" href="{{ asset('apple-touch-icon.png') }}">
        <link rel="manifest" href="{{ asset('manifest.webmanifest') }}">
        <link rel="canonical" href="{{ $canonical }}">

        <meta property="og:site_name" content="The Success Guide">
        <meta property="og:locale" content="en_US">
        <meta property="og:type" content="{{ $openGraphType }}">
        <meta property="og:title" content="{{ $title }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:url" content="{{ $canonical }}">
        <meta property="og:image" content="{{ $image }}">
        @unless ($socialImage)
            <meta property="og:image:type" content="image/png">
            <meta property="og:image:width" content="1200">
            <meta property="og:image:height" content="630">
        @endunless
        <meta property="og:image:alt" content="{{ $imageAlt }}">

        @if ($bookAuthor)
            <meta property="book:author" content="{{ $bookAuthor }}">
        @endif

        @if ($profileFirstName && $profileLastName)
            <meta property="profile:first_name" content="{{ $profileFirstName }}">
            <meta property="profile:last_name" content="{{ $profileLastName }}">
        @endif

        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $title }}">
        <meta name="twitter:description" content="{{ $description }}">
        <meta name="twitter:image" content="{{ $image }}">
        <meta name="twitter:image:alt" content="{{ $imageAlt }}">

        {{ $head ?? '' }}

        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Libre+Franklin:wght@400;500;600;700;800&family=Source+Serif+4:ital,opsz,wght@0,8..60,400;0,8..60,600;1,8..60,400;1,8..60,500&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body>
        <a href="#content" class="fixed left-4 top-4 z-[100] -translate-y-24 bg-navy px-4 py-3 text-sm font-bold text-white transition-transform focus:translate-y-0">
            Skip to content
        </a>

        <x-site-header />

        <main id="content">
            {{ $slot }}
        </main>

        <x-site-footer />
    </body>
</html>
