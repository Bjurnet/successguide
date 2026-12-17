<x-site-layout
    :title="$post->seoTitle"
    :description="$post->description"
    :canonical="$post->url()"
    :author="$post->author"
    open-graph-type="article"
    :social-image="asset($post->image)"
    :social-image-alt="$post->imageAlt"
>
    <x-slot:head>
        @if ($post->authorUrl)
            <meta property="article:author" content="{{ url($post->authorUrl) }}">
        @endif
        <meta property="article:published_time" content="{{ $post->publishedAt->format(DATE_ATOM) }}">
        @if ($post->updatedAt)
            <meta property="article:modified_time" content="{{ $post->updatedAt->format(DATE_ATOM) }}">
        @endif
        @foreach ($post->tags as $tag)
            <meta property="article:tag" content="{{ $tag }}">
        @endforeach
        <script type="application/ld+json">{!! Js::encode($post->structuredData()) !!}</script>
    </x-slot:head>

    <article class="bg-gradient-to-b from-mist-light to-white to-[320px] px-5 py-12 wrap-anywhere sm:px-8 sm:py-16">
        <div class="mx-auto max-w-[720px]">
            <header class="mb-8">
                <a href="{{ route('blog.index') }}" class="text-sm font-bold text-sky-dark hover:underline">← All posts</a>
                <h1 class="mt-6 text-[36px] leading-[1.12] font-extrabold tracking-[-0.015em] text-balance sm:text-[44px]">{{ $post->title }}</h1>
                <p class="mt-5 text-sm font-semibold text-muted">
                    By
                    @if ($post->authorUrl)
                        <a class="text-sky-dark hover:underline" href="{{ url($post->authorUrl) }}">{{ $post->author }}</a>
                    @else
                        {{ $post->author }}
                    @endif
                    · <time datetime="{{ $post->publishedAt->format('Y-m-d') }}">{{ $post->publishedAt->format('F j, Y') }}</time>
                </p>
                <img src="{{ asset($post->image) }}" alt="{{ $post->imageAlt }}" decoding="async" class="mt-8 w-full">
            </header>

            <div class="blog-body">{{ $post->body() }}</div>
        </div>
    </article>

    <x-newsletter-cta />
</x-site-layout>
