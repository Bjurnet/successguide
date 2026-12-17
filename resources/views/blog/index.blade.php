<x-site-layout
    title="Blog — The Success Guide"
    description="Practical advice on building trust, making decisions under pressure, and leading a team."
    :canonical="route('blog.index')"
>
    <section class="bg-gradient-to-b from-mist-light to-white px-5 py-12 text-center sm:px-8 sm:py-16">
        <p class="mb-4 text-[12.5px] font-bold tracking-[0.14em] text-sky-dark">LEADERSHIP IN PRACTICE</p>
        <h1 class="text-[36px] leading-[1.12] font-extrabold tracking-[-0.015em] text-balance sm:text-[44px]">The Success Guide Blog</h1>
        <p class="mx-auto mt-4 max-w-[590px] font-serif text-lg leading-relaxed text-balance text-copy-dark sm:text-[19px]">Practical ways to build trust, make hard calls, and help your team do its best work.</p>
    </section>

    <section aria-label="Blog posts" class="mx-auto max-w-[1080px] divide-y divide-line px-5 pb-10 sm:px-8 sm:pb-16">
        @forelse ($posts as $post)
            <article @class([
                'relative grid items-center gap-6 py-9 first:pt-0 sm:gap-10 md:py-12',
                'md:grid-cols-[1.05fr_1fr] md:gap-14' => $loop->first,
                'md:grid-cols-[280px_1fr]' => ! $loop->first,
            ])>
                <img
                    src="{{ asset($post->image) }}" alt="" decoding="async" loading="{{ $loop->first ? 'eager' : 'lazy' }}"
                    @class(['aspect-5/3 w-full object-cover', 'shadow-[8px_8px_0_#1f8fd0] md:shadow-[12px_12px_0_#1f8fd0]' => $loop->first])
                >
                <div class="max-w-[720px] wrap-anywhere">
                    <time datetime="{{ $post->publishedAt->format('Y-m-d') }}" class="mb-3 block text-[13px] font-semibold text-muted">{{ $post->publishedAt->format('F j, Y') }}</time>
                    <h2 @class(['font-extrabold tracking-[-0.015em] text-balance', 'text-[28px] leading-[1.18] sm:text-[34px]' => $loop->first, 'text-2xl sm:text-[26px]' => ! $loop->first])>
                        <a href="{{ $post->url() }}" class="transition-colors after:absolute after:inset-0 hover:text-sky-dark">{{ $post->title }}</a>
                    </h2>
                    <p class="mt-4 font-serif text-lg leading-[1.6] text-copy-dark">{{ $post->excerpt }}</p>
                    <span aria-hidden="true" class="mt-5 inline-block text-[15px] font-bold text-sky-dark">Read article →</span>
                </div>
            </article>
        @empty
            <p class="pb-8 text-center text-copy">The first article is coming soon.</p>
        @endforelse
    </section>

    <x-newsletter-cta />
</x-site-layout>
