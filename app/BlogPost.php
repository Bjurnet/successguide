<?php

namespace App;

use DateTimeImmutable;
use Illuminate\Support\HtmlString;
use League\CommonMark\Environment\Environment;
use League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension;
use League\CommonMark\Extension\CommonMark\Node\Inline\AbstractWebResource;
use League\CommonMark\Extension\GithubFlavoredMarkdownExtension;
use League\CommonMark\Parser\MarkdownParser;
use League\CommonMark\Renderer\HtmlRenderer;

final readonly class BlogPost
{
    /**
     * @param  list<string>  $tags
     */
    public function __construct(
        public string $slug,
        public string $title,
        public string $seoTitle,
        public string $description,
        public string $excerpt,
        public string $author,
        public ?string $authorUrl,
        public DateTimeImmutable $publishedAt,
        public ?DateTimeImmutable $updatedAt,
        public string $image,
        public string $imageAlt,
        public array $tags,
        private string $markdown,
    ) {}

    public function url(): string
    {
        return route('blog.posts.'.$this->slug);
    }

    /**
     * @return array<string, mixed>
     */
    public function structuredData(): array
    {
        return array_filter([
            '@context' => 'https://schema.org',
            '@type' => 'BlogPosting',
            'headline' => $this->title,
            'description' => $this->description,
            'url' => $this->url(),
            'mainEntityOfPage' => $this->url(),
            'author' => array_filter([
                '@type' => 'Person',
                'name' => $this->author,
                'url' => $this->authorUrl ? url($this->authorUrl) : null,
            ]),
            'datePublished' => $this->publishedAt->format('Y-m-d'),
            'dateModified' => $this->updatedAt?->format('Y-m-d'),
            'image' => asset($this->image),
            'keywords' => $this->tags,
        ]);
    }

    public function body(): HtmlString
    {
        $environment = new Environment(['html_input' => 'strip', 'allow_unsafe_links' => false]);
        $environment->addExtension(new CommonMarkCoreExtension);
        $environment->addExtension(new GithubFlavoredMarkdownExtension);
        $document = (new MarkdownParser($environment))->parse($this->markdown);

        foreach ($document->iterator() as $node) {
            if (! $node instanceof AbstractWebResource) {
                continue;
            }

            $url = $node->getUrl();

            if ($url !== '' && ! preg_match('~^(?:[a-z][a-z0-9+.-]*:|//|#|\?)~i', $url)) {
                $node->setUrl(asset($url));
            }
        }

        return new HtmlString((new HtmlRenderer($environment))->renderDocument($document)->getContent());
    }
}
