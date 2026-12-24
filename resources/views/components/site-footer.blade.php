<footer class="bg-navy text-copy-light">
    <div class="mx-auto grid max-w-[1180px] gap-10 px-5 py-12 sm:px-8 md:grid-cols-[1.4fr_1fr_1fr] md:gap-14 md:py-14">
        <div>
            <a href="{{ route('home') }}" class="text-[17px] font-extrabold tracking-[0.02em] text-white">THE SUCCESS <span class="text-sky-light">GUIDE</span></a>
            <p class="mt-3 max-w-[340px] text-sm leading-relaxed text-[#94a9ba]">How to thrive in the corporate environment — a focused roadmap for peak performance, leadership excellence, and building a trust-based culture. By Edward Bjurstrom.</p>
        </div>
        <div>
            <h2 class="mb-4 text-xs font-bold tracking-[0.14em] text-muted">EXPLORE</h2>
            <nav class="flex flex-col gap-2.5 text-sm" aria-label="Footer navigation">
                <a href="{{ route('home') }}" class="transition-colors hover:text-sky-light">The Book</a>
                <a href="{{ route('blog.index') }}" class="transition-colors hover:text-sky-light">Blog</a>
                <a href="{{ route('newsletter') }}" class="transition-colors hover:text-sky-light">The Newsletter</a>
                <a href="{{ route('coaching') }}" class="transition-colors hover:text-sky-light">Coaching &amp; Speaking</a>
                <a href="{{ route('about') }}" class="transition-colors hover:text-sky-light">About Edward</a>
            </nav>
        </div>
        <div>
            <h2 class="mb-4 text-xs font-bold tracking-[0.14em] text-muted">GET IN TOUCH</h2>
            <div class="flex flex-col gap-2.5 text-sm">
                <a href="mailto:Ed.mountaintopconsult@gmail.com" class="transition-colors hover:text-sky-light">Ed.mountaintopconsult@gmail.com</a>
                <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="transition-colors hover:text-sky-light">Buy on Amazon ↗</a>
                <a href="https://mountaintopconsult.com" target="_blank" rel="noopener" class="transition-colors hover:text-sky-light">Mountain Top Consulting ↗</a>
            </div>
        </div>
    </div>
    <div class="border-t border-white/10">
        <div class="mx-auto flex max-w-[1180px] flex-col gap-2 px-5 py-5 text-xs text-muted sm:px-8 md:flex-row md:justify-between md:text-[13px]">
            <span>© {{ now()->year }} Edward Bjurstrom. All rights reserved.</span>
            <span>For speaking, media, or consulting inquiries: Ed.mountaintopconsult@gmail.com</span>
        </div>
    </div>
</footer>
