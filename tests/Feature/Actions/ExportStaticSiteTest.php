<?php

use App\Actions\ExportStaticSite;
use App\Actions\LoadBlogPosts;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;

beforeEach(function () {
    $this->exportDirectory = storage_path('framework/testing/static-site');
    $this->relativeExportDirectory = 'storage/framework/testing/static-site';

    File::deleteDirectory($this->exportDirectory);
});

afterEach(function () {
    File::deleteDirectory($this->exportDirectory);
});

it('exports every public static route and the public assets', function () {
    config(['app.url' => 'https://successguide.test']);

    Route::middleware('web')->get('/export-check', fn () => response('<!doctype html><h1>Export check</h1>'));

    $exportedRoutes = app(ExportStaticSite::class)->handle(
        $this->relativeExportDirectory,
        'https://example.github.io/successguide/',
    );

    $posts = app(LoadBlogPosts::class)->handle(resource_path('blog'));

    expect($exportedRoutes)
        ->toHaveCount(6 + count($posts))
        ->toContain('/', '/about', '/blog', '/coaching', '/newsletter', '/export-check');

    $blogIndex = File::get($this->exportDirectory.'/blog/index.html');

    foreach ($posts as $post) {
        $slug = $post->slug;
        $url = 'https://example.github.io/successguide/blog/'.$slug;
        $html = File::get($this->exportDirectory.'/blog/'.$slug.'/index.html');

        expect($exportedRoutes)->toContain('/blog/'.$slug)
            ->and($blogIndex)->toContain('href="'.$url.'"')
            ->and($html)->toContain('<link rel="canonical" href="'.$url.'">')
            ->toContain('<meta property="og:type" content="article">')
            ->toContain('<meta property="og:url" content="'.$url.'">')
            ->toContain('<script type="application/ld+json">');
    }

    $expectedFiles = [
        'index.html',
        'blog/index.html',
        'about/index.html',
        'coaching/index.html',
        'newsletter/index.html',
        'export-check/index.html',
        'favicon.ico',
        'icon.svg',
        'apple-touch-icon.png',
        'manifest.webmanifest',
        'icon-192.png',
        'icon-mask.png',
        'icon-512.png',
        'images/edward-bjurstrom.jpg',
        'images/the-success-guide-og.png',
        '.nojekyll',
    ];

    foreach ($expectedFiles as $path) {
        expect(File::exists($this->exportDirectory.'/'.$path))->toBeTrue();
    }

    expect(File::exists($this->exportDirectory.'/index.php'))->toBeFalse()
        ->and(File::get($this->exportDirectory.'/index.html'))
        ->toContain('https://example.github.io/successguide/about')
        ->toContain('<link rel="canonical" href="https://example.github.io/successguide">')
        ->toContain('<meta property="og:url" content="https://example.github.io/successguide">')
        ->toContain('<meta property="book:author" content="https://example.github.io/successguide/about">')
        ->toContain('<meta property="og:image" content="https://example.github.io/successguide/images/the-success-guide-og.png">')
        ->toContain('<link rel="icon" href="https://example.github.io/successguide/favicon.ico" sizes="32x32">')
        ->toContain('<link rel="icon" href="https://example.github.io/successguide/icon.svg" type="image/svg+xml">')
        ->toContain('<link rel="manifest" href="https://example.github.io/successguide/manifest.webmanifest">')
        ->toContain('https://example.github.io/successguide/build/assets/');

    expect(File::exists($this->exportDirectory.'/og-image/index.html'))->toBeFalse();

    foreach (range(1, 4) as $module) {
        expect(File::exists($this->exportDirectory.'/amazon-a-plus/module-'.$module.'/index.html'))->toBeFalse();
    }
});

it('falls back to the configured application URL', function () {
    config(['app.url' => 'https://configured.example/site']);

    app(ExportStaticSite::class)->handle($this->relativeExportDirectory);

    expect(File::get($this->exportDirectory.'/index.html'))
        ->toContain('https://configured.example/site/about')
        ->toContain('https://configured.example/site/build/assets/');
});

it('rejects output directories outside the project', function (string $outputDirectory) {
    expect(fn () => app(ExportStaticSite::class)->handle($outputDirectory))
        ->toThrow(InvalidArgumentException::class, 'project-relative child directory');
})->with([
    'parent directory' => '../static-site',
    'absolute directory' => '/tmp/static-site',
]);

it('fails when a route cannot be rendered successfully', function () {
    Route::middleware('web')->get('/broken-export', fn () => response('Broken', 500));

    expect(fn () => app(ExportStaticSite::class)->handle($this->relativeExportDirectory))
        ->toThrow(RuntimeException::class, 'Route /broken-export returned HTTP 500.');
});

it('rejects invalid site URLs', function (string $siteUrl) {
    expect(fn () => app(ExportStaticSite::class)->handle($this->relativeExportDirectory, $siteUrl))
        ->toThrow(InvalidArgumentException::class, 'absolute HTTP or HTTPS URL');
})->with([
    'relative URL' => '/successguide',
    'unsupported scheme' => 'ftp://example.com',
    'missing host' => 'not-a-url',
]);
