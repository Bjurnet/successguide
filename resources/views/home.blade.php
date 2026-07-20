<x-site-layout
    title="The Success Guide — Edward Bjurstrom"
    description="The practical guide to thriving at work, leading under pressure, and building trust by Edward Bjurstrom."
    :canonical="route('home')"
    open-graph-type="book"
    :book-author="route('about')"
>
    <aside class="bg-navy px-5 py-2.5 text-center text-[13px] font-medium text-copy-light sm:text-[13.5px]">
        <span class="font-bold text-sky-light">Now available</span> — The Success Guide is out in paperback and Kindle.
        <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="font-semibold text-white underline decoration-white/40 underline-offset-2 hover:decoration-white">Get it on Amazon →</a>
    </aside>

    <section class="bg-gradient-to-b from-mist-light to-white">
        <div class="mx-auto grid max-w-[1180px] items-center gap-12 px-5 py-14 sm:px-8 md:grid-cols-[1.15fr_.85fr] md:gap-16 md:py-18">
            <div>
                <p class="mb-[18px] text-xs font-bold tracking-[0.14em] text-sky sm:text-[12.5px]">NEW FROM EDWARD BJURSTROM · 40 YEARS OF PHARMA LEADERSHIP</p>
                <h1 class="text-[36px] leading-[1.12] font-extrabold tracking-[-0.015em] text-balance sm:text-[46px]">Careers don't stall for lack of talent. They stall because of how people think under pressure.</h1>
                <p class="mt-[22px] max-w-[540px] font-serif text-[18px] leading-[1.6] text-copy-dark sm:text-[19px] sm:leading-[1.55]">I spent four decades leading teams of up to 1,500 people at Amgen and Gilead. <em>The Success Guide</em> is everything I learned about how people actually think, lead, and build trust — distilled into one practical roadmap.</p>
                <div class="mt-[30px] flex flex-col items-start gap-3.5 sm:flex-row sm:items-center">
                    <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="bg-sky px-[30px] py-[15px] text-center text-base font-bold text-white shadow-[0_4px_14px_rgba(31,143,208,.35)] transition-colors hover:bg-sky-dark">Get the Book on Amazon →</a>
                    <a href="{{ route('newsletter') }}" class="border-[1.5px] border-[#9cc6de] px-6 py-[14px] text-[15px] font-semibold text-sky-dark transition-colors hover:bg-mist-light">Join the Newsletter</a>
                </div>
                <div class="mt-[26px] flex flex-wrap items-center gap-2 text-[13.5px] text-muted">
                    <span class="tracking-[2px] text-star" aria-label="5 stars">★★★★★</span>
                    <span>Paperback &amp; Kindle · Published December 2025</span>
                </div>
            </div>
            <div class="flex justify-center py-3 md:py-0">
                <picture>
                    <source
                        type="image/webp"
                        srcset="{{ asset('images/the-success-guide-cover-260.webp') }} 260w, {{ asset('images/the-success-guide-cover-320.webp') }} 320w, {{ asset('images/the-success-guide-cover-500.webp') }} 500w, {{ asset('images/the-success-guide-cover-640.webp') }} 640w, {{ asset('images/the-success-guide-cover-1000.webp') }} 1000w"
                        sizes="(min-width: 640px) 320px, 250px"
                    >
                    <img src="{{ asset('images/the-success-guide-cover.png') }}" alt="The Success Guide: How to Thrive in the Corporate Environment book cover" width="1000" height="1499" loading="eager" fetchpriority="high" decoding="async" class="w-[250px] -rotate-3 shadow-[18px_15px_0_#0e1e2b,0_26px_50px_rgba(14,30,43,.25)] sm:w-[320px] sm:-rotate-4">
                </picture>
            </div>
        </div>
    </section>

    <section class="bg-navy" aria-label="Author credentials">
        <div class="mx-auto flex max-w-[1180px] flex-wrap justify-center gap-x-16 gap-y-3 px-5 py-[22px] text-center text-xs font-bold tracking-[0.1em] text-copy-light sm:px-8 sm:text-[13px]">
            <span>18 YEARS AT AMGEN</span>
            <span>12 YEARS AT GILEAD</span>
            <span>TEAMS OF 1,500+</span>
            <span>FOUNDER, MOUNTAIN TOP CONSULTING</span>
        </div>
    </section>

    <section class="mx-auto max-w-[820px] px-5 py-[76px] text-center sm:px-8">
        <div class="h-10 font-serif text-6xl leading-none text-sky" aria-hidden="true">“</div>
        <blockquote class="font-serif text-[23px] leading-[1.45] font-semibold text-navy text-balance sm:text-[28px] sm:leading-[1.4]">The way people think is the origin of all spectacular failures and the genius of all superior accomplishments.</blockquote>
        <p class="mt-4 text-xs font-bold tracking-[0.1em] text-muted sm:text-[13px]">THE CORE THESIS OF THE SUCCESS GUIDE</p>
    </section>

    <section class="bg-navy px-5 pt-16 text-white sm:px-8 sm:pt-[72px]">
        <div class="mx-auto grid max-w-[1180px] gap-10 lg:grid-cols-[minmax(220px,300px)_minmax(0,1fr)] lg:items-end lg:gap-12">
            <div class="pb-2 lg:self-center lg:pb-12">
                <p class="mb-3.5 text-[12.5px] font-bold tracking-[0.16em] text-sky-light">HOW THE BOOK IS ORGANIZED</p>
                <h2 class="text-4xl leading-[1.1] font-extrabold">Five parts.<br>One climb.</h2>
                <p class="mt-4 text-[15px] leading-relaxed text-[#94a9ba]">Each part builds on the last, from the way your brain works under stress to a complete real-world case study.</p>
            </div>
            <div class="grid grid-cols-1 items-end gap-2.5 sm:grid-cols-5">
                <article class="min-h-[150px] border-t-4 border-sky-light bg-navy-soft p-4 sm:min-h-[170px]">
                    <div class="mb-2 text-[21px] font-extrabold text-sky-light">01</div>
                    <h3 class="text-sm leading-[1.3] font-bold">How Humans Think &amp; Work</h3>
                    <p class="mt-1.5 text-xs leading-[1.45] text-[#94a9ba]">Fear, stress &amp; EQ</p>
                </article>
                <article class="min-h-[150px] border-t-4 border-sky-light bg-navy-soft p-4 sm:min-h-[210px]">
                    <div class="mb-2 text-[21px] font-extrabold text-sky-light">02</div>
                    <h3 class="text-sm leading-[1.3] font-bold">The Individual</h3>
                    <p class="mt-1.5 text-xs leading-[1.45] text-[#94a9ba]">Growth mindset, focus &amp; flow</p>
                </article>
                <article class="min-h-[150px] border-t-4 border-sky-light bg-navy-soft p-4 sm:min-h-[250px]">
                    <div class="mb-2 text-[21px] font-extrabold text-sky-light">03</div>
                    <h3 class="text-sm leading-[1.3] font-bold">Teams</h3>
                    <p class="mt-1.5 text-xs leading-[1.45] text-[#94a9ba]">Group flow on real teams</p>
                </article>
                <article class="min-h-[150px] border-t-4 border-sky-light bg-navy-soft p-4 sm:min-h-[290px]">
                    <div class="mb-2 text-[21px] font-extrabold text-sky-light">04</div>
                    <h3 class="text-sm leading-[1.3] font-bold">Leaders</h3>
                    <p class="mt-1.5 text-xs leading-[1.45] text-[#94a9ba]">Trust, vision &amp; alignment</p>
                </article>
                <article class="min-h-[150px] border-t-4 border-white bg-sky p-4 text-[#0d1418] sm:min-h-[330px]">
                    <div class="mb-2 text-[21px] font-extrabold">05</div>
                    <h3 class="text-sm leading-[1.3] font-extrabold">Case Study</h3>
                    <p class="mt-1.5 text-xs leading-[1.45] text-[#0e2a3c]">Applied in a real, high-stakes setting</p>
                </article>
            </div>
        </div>
    </section>

    <section class="px-5 py-[76px] sm:px-8">
        <div class="mx-auto max-w-[1180px]">
            <div class="mb-12 max-w-[640px]">
                <p class="mb-3.5 text-[12.5px] font-bold tracking-[0.14em] text-sky">WHAT YOU'LL TAKE AWAY</p>
                <h2 class="text-[28px] leading-tight font-extrabold tracking-[-0.01em] sm:text-[30px]">Ideas you'll use the same week you read them</h2>
                <p class="mt-3.5 text-base leading-relaxed text-copy">Every chapter ends with key takeaways, so the book works as an actual guide — not just a good read.</p>
            </div>
            <div class="grid gap-x-11 gap-y-9 md:grid-cols-2 lg:grid-cols-3">
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">Emotional intelligence over IQ</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">Why self-awareness, self-management, and empathy — not raw intelligence — decide who thrives when pressure hits.</p></article>
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">Trust as the operating system</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">I've watched brilliant strategies fail on broken trust. Learn how trust is built, how it breaks, and how to rebuild it.</p></article>
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">The Vision Stack</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">A five-level framework for aligning your organization — from vision and mission down to daily goals.</p></article>
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">Group flow, the performance multiplier</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">Ten triggers that explain why crisis teams perform extraordinary feats — and how to cultivate them deliberately.</p></article>
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">Mindfulness that reduces errors</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">Not meditation — task-focused awareness, and a systemic view of human error that goes beyond blame-and-retrain.</p></article>
                <article class="border-t-4 border-sky pt-5"><h3 class="text-[16.5px] font-bold">Storytelling as a leadership skill</h3><p class="mt-2 text-[14.5px] leading-[1.6] text-copy">Stories bypass defensiveness and stick where information doesn't. A practical method for building your own.</p></article>
            </div>
        </div>
    </section>

    <section class="bg-mist px-5 py-[72px] sm:px-8">
        <div class="mx-auto max-w-[1180px]">
            <h2 class="text-center text-[28px] font-extrabold sm:text-[30px]">What readers are saying</h2>
            <div class="mt-9 grid gap-[22px] md:grid-cols-2 lg:grid-cols-3">
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“Like having a guidebook and a teacher all in one. Very practical, very human, and intended to help people succeed, not just survive.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Noma Jack · Noma Reads Blog</p></article>
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“Careers don't usually stall because people lack ability. They stall because people don't really understand how humans think, feel, and react when the pressure is on.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Emma Lee · BestReviewsClub</p></article>
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“Unlike most corporate success books, this one doesn't rush to hacks, slogans, or five-step shortcuts. It slows you down — and that's precisely its strength.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Harper Quinn · Harper Quinn Blog</p></article>
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“A useful framework which can help advance your career in every aspect: from improving productivity to enhancing leadership skills.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Sanne Vander · Discovery Book Reviews</p></article>
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“It isn't about racing to the top. It's about understanding the terrain, managing yourself well, and climbing in a way that actually lasts.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Cody Avery · The Thought Shelf</p></article>
                <article class="border border-line bg-white p-7 shadow-[10px_10px_0_#d9ecf6]"><div class="mb-3.5 tracking-[2px] text-star" aria-label="5 stars">★★★★★</div><blockquote class="font-serif text-[15.5px] leading-[1.6] italic text-[#22384a]">“This wasn't your average business book. Each topic comes with background, history, and relevance — brought to life through practical application.”</blockquote><p class="mt-4 text-[13px] font-semibold text-muted">Jill Rey · For the Love of the Page</p></article>
            </div>
            <div class="mt-9 text-center"><a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="inline-block bg-sky px-8 py-[15px] text-[15.5px] font-bold text-white transition-colors hover:bg-sky-dark">Read it for yourself — Get the Book →</a></div>
        </div>
    </section>

    <section class="bg-navy text-white">
        <div class="mx-auto grid max-w-[1180px] items-center gap-10 px-5 py-[60px] sm:px-8 md:grid-cols-[auto_1fr] md:gap-12">
            <picture>
                <source
                    type="image/webp"
                    srcset="{{ asset('images/edward-bjurstrom-160.webp') }} 160w, {{ asset('images/edward-bjurstrom-240.webp') }} 240w, {{ asset('images/edward-bjurstrom-320.webp') }} 320w"
                    sizes="180px"
                >
                <img src="{{ asset('images/edward-bjurstrom.jpg') }}" alt="Edward Bjurstrom" width="180" height="216" loading="lazy" decoding="async" class="h-[216px] w-[180px] object-cover shadow-[14px_14px_0_#1f8fd0]">
            </picture>
            <div>
                <h2 class="text-[26px] font-extrabold">Hi, I'm Ed Bjurstrom.</h2>
                <p class="mt-3 max-w-[640px] text-base leading-[1.6] text-copy-light">I helped grow Amgen from startup to global leader, ran manufacturing for Gilead in Southern California, and co-founded a nonprofit serving medical clinics across Africa. This book is the guide I wish someone had handed me forty years ago.</p>
                <a href="{{ route('about') }}" class="mt-[18px] inline-block text-[15px] font-semibold text-sky-light transition-colors hover:text-[#8ed0f0]">Read my story →</a>
            </div>
        </div>
    </section>

    <section class="border-b border-line">
        <div class="mx-auto flex max-w-[1180px] flex-col items-start justify-between gap-5 px-5 py-9 sm:px-8 md:flex-row md:items-center">
            <p class="text-base text-[#22384a]"><span class="font-bold">Want to go deeper than the book?</span> <span class="text-copy">I coach executives and teams through Mountain Top Consulting.</span></p>
            <a href="{{ route('coaching') }}" class="whitespace-nowrap text-[15px] font-semibold text-sky-dark hover:text-sky">Coaching &amp; speaking →</a>
        </div>
    </section>

    <x-newsletter-cta />
</x-site-layout>
