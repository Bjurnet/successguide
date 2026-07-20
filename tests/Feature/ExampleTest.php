<?php

it('renders the public site pages', function (string $route, string $heading) {
    $this->get(route($route))
        ->assertSuccessful()
        ->assertSeeText($heading)
        ->assertSeeText('THE SUCCESS GUIDE');
})->with([
    'home' => ['home', "Careers don't stall for lack of talent."],
    'about' => ['about', "I've spent forty years learning how people really work."],
    'coaching' => ['coaching', 'The book gives you the map.'],
    'newsletter' => ['newsletter', 'The Success Guide Newsletter'],
]);

it('serves responsive image candidates with intrinsic dimensions', function (string $route, string $image) {
    $this->get(route($route))
        ->assertSuccessful()
        ->assertSee($image, escape: false)
        ->assertSee('type="image/webp"', escape: false)
        ->assertSee('srcset=', escape: false)
        ->assertSee('sizes=', escape: false)
        ->assertSee('width=', escape: false)
        ->assertSee('height=', escape: false)
        ->assertSee('decoding="async"', escape: false);
})->with([
    'home' => ['home', 'the-success-guide-cover-260.webp'],
    'about' => ['about', 'edward-bjurstrom-160.webp'],
    'newsletter' => ['newsletter', 'the-success-guide-cover-130.webp'],
]);
