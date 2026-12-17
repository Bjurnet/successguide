@props(['compact' => false])

<section {{ $attributes->class(['border-t-8 border-sky bg-mist px-5 text-center sm:px-8', 'py-12 sm:py-16' => ! $compact, 'py-10' => $compact]) }}>
    <h2 class="text-2xl font-extrabold text-navy sm:text-[26px]">The Success Guide Newsletter</h2>
    <p class="mx-auto mt-2 max-w-2xl text-[15px] leading-relaxed text-copy sm:text-[15.5px]">One practical leadership insight, every other week. No fluff — just what forty years taught me.</p>
    <form action="{{ config('services.formsubmit.newsletter_endpoint') }}" method="post" class="mx-auto mt-6 flex max-w-[470px] flex-col gap-2.5 sm:flex-row">
        <input type="hidden" name="_subject" value="New newsletter signup — The Success Guide">
        <input type="text" name="_honey" tabindex="-1" autocomplete="off" aria-hidden="true" class="hidden">
        <label for="newsletter-email-{{ $compact ? 'compact' : 'full' }}" class="sr-only">Email address</label>
        <input id="newsletter-email-{{ $compact ? 'compact' : 'full' }}" name="email" type="email" autocomplete="email" required placeholder="you@company.com" class="min-w-0 flex-1 border-[1.5px] border-[#a9cde4] bg-white px-[18px] py-3.5 text-[14.5px] text-navy placeholder:text-[#7b90a1]">
        <button type="submit" class="bg-sky px-7 py-3.5 text-[15px] font-bold text-white transition-colors hover:bg-sky-dark">Subscribe</button>
    </form>
</section>
