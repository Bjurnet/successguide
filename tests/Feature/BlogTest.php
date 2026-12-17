<?php

use App\Actions\ExportStaticSite;
use App\Actions\LoadBlogPosts;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

beforeEach(function () {
    $this->directory = storage_path('framework/testing/blog-'.Str::uuid());
    File::ensureDirectoryExists($this->directory);

    $this->post = <<<'MARKDOWN'
    ---
    status: published
    slug: leading-well
    title: "Questions & answers"
    seo_title: Questions for a team meeting
    description: >-
      Advice for
      leaders.
    excerpt: Ask your team.
    author: Guest Writer
    author_url: /about
    published_at: 2026-01-20
    updated_at: '2026-01-25'
    image: /images/edward-bjurstrom.jpg
    image_alt: Author portrait
    tags: [Leadership, Communication]
    ---

    ## A better question

    Try **listening** before you [respond](/about).

    ![Book cover](images/the-success-guide-cover.png)

    ![Other image](https://example.com/photo.jpg)

    [External](https://example.org) and [unsafe](javascript:alert(1))

    <script>alert(2)</script>
    MARKDOWN;
});

afterEach(function () {
    File::deleteDirectory($this->directory);
});

it('lists published posts newest first and exports only published content with its metadata', function () {
    File::put($this->directory.'/a.md', str_replace(
        ['leading-well', 'Questions & answers', '2026-01-20'],
        ['another-post', 'Older post', '2025-01-01'],
        $this->post,
    ));
    File::put($this->directory.'/b.md', $this->post);
    File::put($this->directory.'/c.md', "---\nstatus: draft\nslug: unpublished\n---\nPrivate notes");

    $posts = app(LoadBlogPosts::class)->handle($this->directory);
    expect($posts->keys()->all())->toBe(['leading-well', 'another-post']);

    $this->mock(LoadBlogPosts::class)->shouldReceive('handle')->with(resource_path('blog'))->andReturn($posts);
    Route::middleware('web')->group(base_path('routes/web.php'));
    Route::getRoutes()->refreshNameLookups();

    $base = 'https://example.github.io/project';
    $output = $this->directory.'/export';
    app(ExportStaticSite::class)->handle(Str::after($output, base_path().'/'), $base);

    expect(Route::has('blog.posts.unpublished'))->toBeFalse()
        ->and($output.'/blog/unpublished')->not->toBeDirectory()
        ->and(File::get($output.'/blog/index.html'))
        ->toContain('href="'.$base.'/blog/leading-well"', 'Ask your team.', 'Older post')
        ->not->toContain('unpublished', 'Private notes');

    $html = File::get($output.'/blog/leading-well/index.html');
    expect($html)
        ->toContain('<title>Questions for a team meeting</title>')
        ->toContain('<meta name="author" content="Guest Writer">')
        ->toContain('<meta name="description" content="Advice for leaders.">')
        ->toContain('<meta property="og:image" content="'.$base.'/images/edward-bjurstrom.jpg">')
        ->toContain('<meta name="twitter:image:alt" content="Author portrait">')
        ->toContain('<meta property="article:modified_time" content="2026-01-25T00:00:00+00:00">')
        ->toContain('<h2>A better question</h2>', '<strong>listening</strong>')
        ->toContain('<a href="'.$base.'/about">respond</a>')
        ->toContain('src="'.$base.'/images/the-success-guide-cover.png" alt="Book cover"')
        ->toContain('src="https://example.com/photo.jpg"', 'href="https://example.org"')
        ->not->toContain('javascript:', '<script>alert', 'status: published');

    $document = new DOMDocument;
    $document->loadHTML($html, LIBXML_NOERROR | LIBXML_NOWARNING);
    $xpath = new DOMXPath($document);
    $schema = json_decode(
        $xpath->evaluate('string(//head/script[@type="application/ld+json"])'),
        associative: true,
        flags: JSON_THROW_ON_ERROR,
    );

    expect($schema)->toMatchArray([
        '@context' => 'https://schema.org',
        '@type' => 'BlogPosting',
        'headline' => 'Questions & answers',
        'description' => 'Advice for leaders.',
        'datePublished' => '2026-01-20',
        'dateModified' => '2026-01-25',
        'url' => $base.'/blog/leading-well',
        'author' => ['@type' => 'Person', 'name' => 'Guest Writer', 'url' => $base.'/about'],
        'image' => $base.'/images/edward-bjurstrom.jpg',
        'keywords' => ['Leadership', 'Communication'],
    ]);
});

it('rejects invalid metadata instead of inferring it from the file', function (string $field, string $replacement) {
    File::put($this->directory.'/broken.md', str_replace($field, $replacement, $this->post));

    expect(fn () => app(LoadBlogPosts::class)->handle($this->directory))
        ->toThrow(InvalidArgumentException::class, 'broken.md');
})->with([
    'missing status' => ['status: published', ''],
    'unknown status' => ['status: published', 'status: pending'],
    'invalid YAML' => ['title: "Questions & answers"', 'title: ['],
    'missing title' => ['title: "Questions & answers"', ''],
    'missing SEO title' => ['seo_title: Questions for a team meeting', ''],
    'missing excerpt' => ['excerpt: Ask your team.', ''],
    'missing publication date' => ['published_at: 2026-01-20', ''],
    'missing author' => ['author: Guest Writer', ''],
    'unsafe slug' => ['slug: leading-well', 'slug: ../about'],
    'invalid date' => ['published_at: 2026-01-20', "published_at: '2026-02-30'"],
    'unsafe image' => ['/images/edward-bjurstrom.jpg', 'javascript:alert(1)'],
]);

it('rejects duplicate published slugs', function () {
    File::put($this->directory.'/one.md', $this->post);
    File::put($this->directory.'/two.md', $this->post);

    expect(fn () => app(LoadBlogPosts::class)->handle($this->directory))
        ->toThrow(InvalidArgumentException::class, 'duplicate published slug leading-well');
});
