<header class="sticky top-0 z-50 border-b border-line/80 bg-white/95 backdrop-blur-lg">
    <div class="mx-auto flex max-w-[1180px] items-center justify-between gap-6 px-5 py-4 sm:px-8">
        <a href="{{ route('home') }}" class="text-[15px] font-extrabold tracking-[0.02em] text-navy sm:text-[17px]">
            THE SUCCESS <span class="text-sky">GUIDE</span>
        </a>

        <nav class="hidden items-center gap-7 text-sm font-semibold text-[#28414f] lg:flex" aria-label="Primary navigation">
            <a href="{{ route('home') }}" @class(['transition-colors hover:text-sky', 'text-sky' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>The Book</a>
            <a href="{{ route('blog.index') }}" @class(['transition-colors hover:text-sky', 'text-sky' => request()->routeIs('blog.*')]) @if (request()->routeIs('blog.index')) aria-current="page" @endif>Blog</a>
            <a href="{{ route('newsletter') }}" @class(['transition-colors hover:text-sky', 'text-sky' => request()->routeIs('newsletter')]) @if (request()->routeIs('newsletter')) aria-current="page" @endif>Newsletter</a>
            <a href="{{ route('coaching') }}" @class(['transition-colors hover:text-sky', 'text-sky' => request()->routeIs('coaching')]) @if (request()->routeIs('coaching')) aria-current="page" @endif>Coaching</a>
            <a href="{{ route('about') }}" @class(['transition-colors hover:text-sky', 'text-sky' => request()->routeIs('about')]) @if (request()->routeIs('about')) aria-current="page" @endif>About Edward</a>
            <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="bg-sky px-5 py-2.5 text-white transition-colors hover:bg-sky-dark">Buy on Amazon</a>
        </nav>

        <details class="group lg:hidden" data-mobile-menu>
            <summary class="flex cursor-pointer list-none items-center gap-2 px-1 py-2 text-sm font-bold text-navy [&::-webkit-details-marker]:hidden">
                <span>Menu</span>
                <svg class="size-4 transition-transform group-open:rotate-180" viewBox="0 0 20 20" fill="none" aria-hidden="true">
                    <path d="m5 7.5 5 5 5-5" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" />
                </svg>
            </summary>
            <nav class="absolute inset-x-0 top-full flex w-full flex-col gap-1 border-y border-line bg-white px-5 py-3 text-sm font-semibold text-[#28414f] shadow-xl sm:px-8" aria-label="Mobile navigation">
                <a href="{{ route('home') }}" @class(['px-3 py-2.5 transition-colors hover:bg-mist', 'bg-mist text-sky' => request()->routeIs('home')]) @if (request()->routeIs('home')) aria-current="page" @endif>The Book</a>
                <a href="{{ route('blog.index') }}" @class(['px-3 py-2.5 transition-colors hover:bg-mist', 'bg-mist text-sky' => request()->routeIs('blog.*')]) @if (request()->routeIs('blog.index')) aria-current="page" @endif>Blog</a>
                <a href="{{ route('newsletter') }}" @class(['px-3 py-2.5 transition-colors hover:bg-mist', 'bg-mist text-sky' => request()->routeIs('newsletter')]) @if (request()->routeIs('newsletter')) aria-current="page" @endif>Newsletter</a>
                <a href="{{ route('coaching') }}" @class(['px-3 py-2.5 transition-colors hover:bg-mist', 'bg-mist text-sky' => request()->routeIs('coaching')]) @if (request()->routeIs('coaching')) aria-current="page" @endif>Coaching</a>
                <a href="{{ route('about') }}" @class(['px-3 py-2.5 transition-colors hover:bg-mist', 'bg-mist text-sky' => request()->routeIs('about')]) @if (request()->routeIs('about')) aria-current="page" @endif>About Edward</a>
                <a href="https://www.amazon.com/dp/B0G4RBL543" target="_blank" rel="noopener" class="mt-1 bg-sky px-3 py-2.5 text-center text-white hover:bg-sky-dark">Buy on Amazon</a>
            </nav>
        </details>
    </div>
</header>
