<x-site-layout
    title="Newsletter — The Success Guide"
    description="One practical leadership idea about trust, pressure, and leading well, delivered every other week by Edward Bjurstrom."
    :canonical="route('newsletter')"
>
    <section class="bg-gradient-to-b from-mist-light to-white px-5 py-16 text-center sm:px-8 sm:py-[76px]">
        <div class="mx-auto max-w-[760px]">
            <p class="mb-[18px] text-[12.5px] font-bold tracking-[0.14em] text-sky">FREE · EVERY OTHER WEEK</p>
            <h1 class="text-[36px] leading-[1.12] font-extrabold tracking-[-0.015em] sm:text-[44px]">The Success Guide Newsletter</h1>
            <p class="mt-5 font-serif text-[18px] leading-[1.6] text-copy-dark sm:text-[19px]">One practical idea about trust, pressure, and leading well — written the way I'd tell it to you over coffee. It took me forty years to learn these lessons. You'll get one every two weeks.</p>
            <form action="{{ config('services.formsubmit.newsletter_endpoint') }}" method="post" class="mx-auto mt-8 flex max-w-[500px] flex-col gap-2.5 sm:flex-row">
                <input type="hidden" name="_subject" value="New newsletter signup — The Success Guide">
                <input type="text" name="_honey" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
                <label for="newsletter-email" class="sr-only">Email address</label>
                <input id="newsletter-email" name="email" type="email" autocomplete="email" required placeholder="you@company.com" class="min-w-0 flex-1 border-[1.5px] border-[#a9cde4] bg-white px-[18px] py-3.5 text-[15px] text-navy placeholder:text-[#7b90a1]">
                <button type="submit" class="bg-sky px-7 py-3.5 text-[15.5px] font-bold text-white shadow-[0_4px_14px_rgba(31,143,208,.35)] transition-colors hover:bg-sky-dark">Subscribe free</button>
            </form>
            <p class="mt-[18px] text-[13.5px] text-muted">No spam, no selling your address. Unsubscribe anytime.</p>
        </div>
    </section>

    <section class="border-t border-[#dde4ea] px-5 py-[68px] sm:px-8">
        <div class="mx-auto max-w-[1180px]">
            <h2 class="text-center text-[28px] font-extrabold">What lands in your inbox</h2>
            <div class="mt-10 grid gap-[22px] md:grid-cols-3">
                <article class="border border-line p-[30px]"><div class="text-[26px] font-extrabold text-sky">01</div><h3 class="mt-3 text-[16.5px] font-bold">One idea, fully worked</h3><p class="mt-2 text-[14.5px] leading-[1.65] text-copy">Not a link roundup. Each issue takes one idea — trust, group flow, the Zone of Creative Tension — and shows you how to use it that week.</p></article>
                <article class="border border-line p-[30px]"><div class="text-[26px] font-extrabold text-sky">02</div><h3 class="mt-3 text-[16.5px] font-bold">Stories from the floor</h3><p class="mt-2 text-[14.5px] leading-[1.65] text-copy">Real moments from forty years in biopharma — leadership missteps included. I've found stories teach what bullet points can't.</p></article>
                <article class="border border-line p-[30px]"><div class="text-[26px] font-extrabold text-sky">03</div><h3 class="mt-3 text-[16.5px] font-bold">Tools you can hand your team</h3><p class="mt-2 text-[14.5px] leading-[1.65] text-copy">Frameworks from the book — the Vision Stack, the four EQ competencies, flow triggers — broken into steps you can apply Monday morning.</p></article>
            </div>
        </div>
    </section>

    <section class="bg-mist px-5 py-[68px] sm:px-8">
        <div class="mx-auto max-w-[820px]">
            <h2 class="text-center text-[26px] font-extrabold">Recent themes</h2>
            <p class="mt-2.5 text-center text-[15.5px] text-copy">A taste of what subscribers have been reading.</p>
            <div class="mt-9 grid gap-3">
                <article class="flex flex-col justify-between gap-2 border border-line bg-white px-[26px] py-5 sm:flex-row sm:items-baseline sm:gap-6"><h3 class="text-[15.5px] font-semibold">The real reason careers stall (it's not what you think)</h3><p class="shrink-0 text-[13px] text-muted">On thinking under pressure</p></article>
                <article class="flex flex-col justify-between gap-2 border border-line bg-white px-[26px] py-5 sm:flex-row sm:items-baseline sm:gap-6"><h3 class="text-[15.5px] font-semibold">Trust is not a soft skill. It's the operating system.</h3><p class="shrink-0 text-[13px] text-muted">On leading teams</p></article>
                <article class="flex flex-col justify-between gap-2 border border-line bg-white px-[26px] py-5 sm:flex-row sm:items-baseline sm:gap-6"><h3 class="text-[15.5px] font-semibold">What a Zambian cornfield taught me about leadership</h3><p class="shrink-0 text-[13px] text-muted">On beliefs vs. facts</p></article>
                <article class="flex flex-col justify-between gap-2 border border-line bg-white px-[26px] py-5 sm:flex-row sm:items-baseline sm:gap-6"><h3 class="text-[15.5px] font-semibold">Where trust actually breaks (hint: not on competence)</h3><p class="shrink-0 text-[13px] text-muted">On genuine care</p></article>
                <article class="flex flex-col justify-between gap-2 border border-line bg-white px-[26px] py-5 sm:flex-row sm:items-baseline sm:gap-6"><h3 class="text-[15.5px] font-semibold">Leading in the Zone of Creative Tension</h3><p class="shrink-0 text-[13px] text-muted">On uncertainty without fear</p></article>
            </div>
        </div>
    </section>

    <section class="px-5 py-[68px] sm:px-8">
        <div class="mx-auto grid max-w-[900px] items-center gap-10 sm:grid-cols-[auto_1fr] sm:gap-11">
            <picture>
                <source
                    type="image/webp"
                    srcset="{{ asset('images/edward-bjurstrom-160.webp') }} 160w, {{ asset('images/edward-bjurstrom-240.webp') }} 240w, {{ asset('images/edward-bjurstrom-320.webp') }} 320w"
                    sizes="150px"
                >
                <img src="{{ asset('images/edward-bjurstrom.jpg') }}" alt="Edward Bjurstrom" width="150" height="180" loading="lazy" decoding="async" class="h-[180px] w-[150px] object-cover shadow-[12px_12px_0_#d9ecf6]">
            </picture>
            <div>
                <h2 class="text-2xl font-extrabold">Written by someone who's actually done it.</h2>
                <p class="mt-2.5 text-[15.5px] leading-[1.65] text-copy">I'm Ed Bjurstrom — 18 years at Amgen, 12 at Gilead, teams of up to 1,500 people, and author of <em>The Success Guide</em>. Every issue comes from real decisions with real consequences, not theory.</p>
                <a href="{{ route('about') }}" class="mt-3.5 inline-block text-[15px] font-semibold text-sky-dark hover:text-sky">More about me →</a>
            </div>
        </div>
    </section>

    <section class="bg-navy text-white">
        <div class="mx-auto grid max-w-[1180px] items-center gap-8 px-5 py-[52px] sm:px-8 md:grid-cols-[auto_1fr_auto] md:gap-11">
            <picture>
                <source
                    type="image/webp"
                    srcset="{{ asset('images/the-success-guide-cover-130.webp') }} 130w, {{ asset('images/the-success-guide-cover-260.webp') }} 260w, {{ asset('images/the-success-guide-cover-320.webp') }} 320w"
                    sizes="130px"
                >
                <img src="{{ asset('images/the-success-guide-cover.png') }}" alt="The Success Guide book cover" width="1000" height="1499" loading="lazy" decoding="async" class="w-[130px] shadow-[12px_10px_0_#1f8fd0]">
            </picture>
            <div>
                <h2 class="text-2xl font-extrabold">The newsletter is the conversation. The book is the map.</h2>
                <p class="mt-2.5 max-w-[560px] text-[15px] leading-[1.6] text-copy-light">The Success Guide lays out the full framework — from how humans think to a complete case study — with key takeaways after every chapter.</p>
            </div>
            <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="justify-self-start whitespace-nowrap bg-sky px-7 py-[15px] text-[15px] font-bold text-white transition-colors hover:bg-sky-dark md:justify-self-auto">Get the Book →</a>
        </div>
    </section>
</x-site-layout>
