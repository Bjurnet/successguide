<?php

it('renders the public site pages', function (string $route, string $heading) {
    $this->get(route($route))
        ->assertSuccessful()
        ->assertSeeText($heading)
        ->assertSeeText('THE SUCCESS GUIDE');
})->with([
    'home' => ['home', 'Master the human side of success.'],
    'about' => ['about', "I've spent forty years learning how people really work."],
    'coaching' => ['coaching', 'The book gives you the map.'],
    'newsletter' => ['newsletter', 'The Success Guide Newsletter'],
]);

it('provides page-specific search and social metadata', function (
    string $route,
    string $title,
    string $description,
    string $openGraphType,
) {
    $response = $this->get(route($route))->assertSuccessful();

    $document = new DOMDocument;
    $document->loadHTML($response->getContent(), LIBXML_NOERROR | LIBXML_NOWARNING);

    $xpath = new DOMXPath($document);
    $metaContent = fn (string $attribute, string $value): string => $xpath->evaluate(
        sprintf('string(//meta[@%s="%s"]/@content)', $attribute, $value),
    );

    expect($xpath->evaluate('string(//title)'))->toBe($title)
        ->and($metaContent('name', 'description'))->toBe($description)
        ->and($metaContent('name', 'author'))->toBe('Edward Bjurstrom')
        ->and($metaContent('name', 'robots'))->toBe('index, follow')
        ->and($xpath->evaluate('string(//link[@rel="canonical"]/@href)'))->toBe(route($route))
        ->and($metaContent('property', 'og:site_name'))->toBe('The Success Guide')
        ->and($metaContent('property', 'og:locale'))->toBe('en_US')
        ->and($metaContent('property', 'og:type'))->toBe($openGraphType)
        ->and($metaContent('property', 'og:title'))->toBe($title)
        ->and($metaContent('property', 'og:description'))->toBe($description)
        ->and($metaContent('property', 'og:url'))->toBe(route($route))
        ->and($metaContent('property', 'og:image'))->toBe(asset('images/the-success-guide-og.png'))
        ->and($metaContent('property', 'og:image:type'))->toBe('image/png')
        ->and($metaContent('property', 'og:image:width'))->toBe('1200')
        ->and($metaContent('property', 'og:image:height'))->toBe('630')
        ->and($metaContent('property', 'og:image:alt'))->toBe('The Success Guide by Edward Bjurstrom — master the human side of success')
        ->and($metaContent('name', 'twitter:card'))->toBe('summary_large_image')
        ->and($metaContent('name', 'twitter:title'))->toBe($title)
        ->and($metaContent('name', 'twitter:description'))->toBe($description)
        ->and($metaContent('name', 'twitter:image'))->toBe(asset('images/the-success-guide-og.png'))
        ->and($metaContent('name', 'twitter:image:alt'))->toBe('The Success Guide by Edward Bjurstrom — master the human side of success');

    if ($route === 'home') {
        expect($metaContent('property', 'book:author'))->toBe(route('about'));
    }

    if ($route === 'about') {
        expect($metaContent('property', 'profile:first_name'))->toBe('Edward')
            ->and($metaContent('property', 'profile:last_name'))->toBe('Bjurstrom');
    }
})->with([
    'book' => [
        'home',
        'The Success Guide — Edward Bjurstrom',
        'The practical guide to thriving at work, leading under pressure, and building trust by Edward Bjurstrom.',
        'book',
    ],
    'author' => [
        'about',
        'About Edward Bjurstrom — The Success Guide',
        'Meet Edward Bjurstrom, author of The Success Guide and a biopharmaceutical leader with more than forty years of experience.',
        'profile',
    ],
    'coaching' => [
        'coaching',
        'Coaching & Speaking — The Success Guide',
        'Executive coaching, organizational consulting, and leadership speaking from Edward Bjurstrom and Mountain Top Consulting.',
        'website',
    ],
    'newsletter' => [
        'newsletter',
        'Newsletter — The Success Guide',
        'One practical leadership idea about trust, pressure, and leading well, delivered every other week by Edward Bjurstrom.',
        'website',
    ],
]);

it('renders the Open Graph image regeneration canvas', function () {
    $this->get(route('og-image'))
        ->assertSuccessful()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', escape: false)
        ->assertSee('width: 1200px', escape: false)
        ->assertSee('height: 630px', escape: false)
        ->assertSeeText('Master the human side of success.')
        ->assertSee('images/the-success-guide-cover.png', escape: false);
});

it('renders a double-resolution Amazon A+ module canvas', function (
    string $route,
    string $copy,
    int $outputHeight,
) {
    $this->get(route($route))
        ->assertSuccessful()
        ->assertSee('<meta name="robots" content="noindex, nofollow">', escape: false)
        ->assertSee('width: 1940px', escape: false)
        ->assertSee('height: '.$outputHeight.'px', escape: false)
        ->assertSee('zoom: 2', escape: false)
        ->assertSeeText($copy);
})->with([
    'hook' => ['amazon-a-plus.module-1', 'Master the human side of success.', 1200],
    'framework' => ['amazon-a-plus.module-2', "You'll learn how to:", 600],
    'organization' => ['amazon-a-plus.module-3', 'Five parts.', 600],
    'author' => ['amazon-a-plus.module-4', 'Edward Bjurstrom', 600],
]);

it('stores the generated Open Graph image at the advertised dimensions', function () {
    $imagePath = public_path('images/the-success-guide-og.png');
    $imageSize = getimagesize($imagePath);

    expect($imagePath)->toBeFile()
        ->and($imageSize)->not->toBeFalse()
        ->and($imageSize[0])->toBe(1200)
        ->and($imageSize[1])->toBe(630)
        ->and($imageSize['mime'])->toBe('image/png');
});

it('publishes the favicon links and generated icon files', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSee('<link rel="icon" href="'.asset('favicon.ico').'" sizes="32x32">', escape: false)
        ->assertSee('<link rel="icon" href="'.asset('icon.svg').'" type="image/svg+xml">', escape: false)
        ->assertSee('<link rel="apple-touch-icon" href="'.asset('apple-touch-icon.png').'">', escape: false)
        ->assertSee('<link rel="manifest" href="'.asset('manifest.webmanifest').'">', escape: false);

    expect(file_get_contents(public_path('icon.svg')))
        ->toContain('fill="#000000"')
        ->toContain('fill="#1f8fd0"');

    foreach ([
        'favicon.ico' => [32, 32],
        'apple-touch-icon.png' => [180, 180],
        'icon-192.png' => [192, 192],
        'icon-mask.png' => [512, 512],
        'icon-512.png' => [512, 512],
    ] as $file => [$expectedWidth, $expectedHeight]) {
        $imageSize = getimagesize(public_path($file));

        expect($imageSize)->not->toBeFalse()
            ->and($imageSize[0])->toBe($expectedWidth)
            ->and($imageSize[1])->toBe($expectedHeight);
    }

    $manifest = json_decode(
        file_get_contents(public_path('manifest.webmanifest')),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    expect($manifest['icons'])->toHaveCount(3)
        ->and($manifest['icons'][1]['purpose'])->toBe('maskable');
});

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

it('lists the author credentials on the home page', function () {
    $this->get(route('home'))
        ->assertSuccessful()
        ->assertSeeTextInOrder([
            '18 YEARS AT AMGEN',
            '12 YEARS AT GILEAD',
            'LEADING 1,500+ PERSONNEL',
            'FOUNDER, MOUNTAIN TOP CONSULTING',
        ])
        ->assertDontSeeText('TEAMS OF 1,500+');
});

it('sends newsletter signups to the FormSubmit endpoint', function (string $route) {
    $this->get(route($route))
        ->assertSuccessful()
        ->assertSee('action="'.config('services.formsubmit.newsletter_endpoint').'" method="post"', escape: false)
        ->assertSee('name="email" type="email"', escape: false)
        ->assertDontSee('kit.com', escape: false);
})->with(['home', 'newsletter', 'blog.index']);
