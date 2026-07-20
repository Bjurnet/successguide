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
