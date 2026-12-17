<?php

namespace App\Actions;

use App\BlogPost;
use DateTimeImmutable;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Validator;
use InvalidArgumentException;
use League\CommonMark\Extension\FrontMatter\Data\SymfonyYamlFrontMatterParser;
use League\CommonMark\Extension\FrontMatter\Exception\InvalidFrontMatterException;
use League\CommonMark\Extension\FrontMatter\FrontMatterParser;

class LoadBlogPosts
{
    public function __construct(private readonly Filesystem $files) {}

    /**
     * @return Collection<string, BlogPost>
     */
    public function handle(string $directory): Collection
    {
        $posts = collect();
        $parser = new FrontMatterParser(new SymfonyYamlFrontMatterParser);

        foreach ($this->files->glob($directory.'/*.md') as $path) {
            try {
                $input = $parser->parse($this->files->get($path));
            } catch (InvalidFrontMatterException $exception) {
                throw new InvalidArgumentException($path.': '.$exception->getMessage(), previous: $exception);
            }

            $fields = $input->getFrontMatter();

            if (! is_array($fields) || ! in_array($fields['status'] ?? null, ['draft', 'published'], true)) {
                throw new InvalidArgumentException("{$path}: set status to draft or published in YAML front matter.");
            }

            if ($fields['status'] === 'draft') {
                continue;
            }

            foreach (['published_at', 'updated_at'] as $field) {
                if (is_int($fields[$field] ?? null)) {
                    $fields[$field] = gmdate('Y-m-d', $fields[$field]);
                }
            }

            $this->validate($fields, $path);

            if ($posts->has($fields['slug'])) {
                throw new InvalidArgumentException("{$path}: duplicate published slug {$fields['slug']}.");
            }

            $posts->put($fields['slug'], new BlogPost(
                slug: $fields['slug'],
                title: $fields['title'],
                seoTitle: $fields['seo_title'],
                description: $fields['description'],
                excerpt: $fields['excerpt'],
                author: $fields['author'],
                authorUrl: $fields['author_url'] ?? null,
                publishedAt: new DateTimeImmutable($fields['published_at']),
                updatedAt: isset($fields['updated_at']) ? new DateTimeImmutable($fields['updated_at']) : null,
                image: $fields['image'],
                imageAlt: $fields['image_alt'],
                tags: $fields['tags'] ?? [],
                markdown: $input->getContent(),
            ));
        }

        return $posts->sortByDesc('publishedAt');
    }

    /**
     * @param  array<string, mixed>  $fields
     */
    private function validate(array $fields, string $path): void
    {
        $url = 'regex:~^(?:/(?!/)|https?://)\S+$~';
        $validator = Validator::make($fields, [
            'slug' => ['required', 'string', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/D'],
            'title' => ['required', 'string'],
            'seo_title' => ['required', 'string'],
            'description' => ['required', 'string'],
            'excerpt' => ['required', 'string'],
            'author' => ['required', 'string'],
            'author_url' => ['sometimes', 'string', $url],
            'published_at' => ['required', 'date_format:Y-m-d'],
            'updated_at' => ['sometimes', 'date_format:Y-m-d', 'after_or_equal:published_at'],
            'image' => ['required', 'string', $url],
            'image_alt' => ['required', 'string'],
            'tags' => ['sometimes', 'list'],
            'tags.*' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            throw new InvalidArgumentException($path.': '.$validator->errors()->first());
        }
    }
}
