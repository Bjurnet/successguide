<?php

namespace App\Actions;

use Illuminate\Contracts\Http\Kernel;
use Illuminate\Filesystem\Filesystem;
use Illuminate\Http\Request;
use Illuminate\Routing\Route;
use Illuminate\Routing\Router;
use Illuminate\Routing\UrlGenerator;
use Illuminate\Support\Collection;
use Illuminate\Support\Str;
use Illuminate\Support\Uri;
use InvalidArgumentException;
use RuntimeException;

class ExportStaticSite
{
    public function __construct(
        private readonly Kernel $kernel,
        private readonly Filesystem $files,
        private readonly Router $router,
        private readonly UrlGenerator $urlGenerator,
    ) {}

    /**
     * @return Collection<int, string>
     */
    public function handle(string $relativeOutputDirectory = 'dist', ?string $siteUrl = null): Collection
    {
        $outputDirectory = $this->outputDirectory($relativeOutputDirectory);
        $siteUrl = $this->siteUrl($siteUrl);

        $this->files->deleteDirectory($outputDirectory);
        $this->files->ensureDirectoryExists($outputDirectory);

        config(['app.url' => $siteUrl]);
        $this->urlGenerator->useOrigin($siteUrl);
        $this->urlGenerator->useAssetOrigin($siteUrl);
        $this->urlGenerator->forceScheme(Uri::of($siteUrl)->scheme());

        $exportedRoutes = $this->exportableRoutes()
            ->map(function (Route $route) use ($outputDirectory): string {
                return $this->exportRoute($route, $outputDirectory);
            });

        $this->copyPublicAssets($outputDirectory);
        $this->files->put($outputDirectory.'/.nojekyll', '');

        return $exportedRoutes;
    }

    private function outputDirectory(string $outputDirectory): string
    {
        $relativePath = Str::of($outputDirectory)
            ->replace('\\', '/')
            ->trim('/');

        $hasUnsafeSegment = Str::startsWith($outputDirectory, ['/', '\\'])
            || preg_match('/^[A-Za-z]:[\\\\\/]/', $outputDirectory) === 1
            || $relativePath
                ->explode('/')
                ->contains(fn (string $segment): bool => in_array($segment, ['', '.', '..'], true));

        if ($relativePath->isEmpty() || $hasUnsafeSegment) {
            throw new InvalidArgumentException('The output directory must be a project-relative child directory.');
        }

        return base_path((string) $relativePath);
    }

    private function siteUrl(?string $siteUrl): string
    {
        $siteUrl = (string) Str::of($siteUrl ?? (string) config('app.url'))->rtrim('/');
        $uri = Uri::of($siteUrl);

        if (! in_array($uri->scheme(), ['http', 'https'], true) || $uri->host() === null) {
            throw new InvalidArgumentException('The site URL must be an absolute HTTP or HTTPS URL.');
        }

        return $siteUrl;
    }

    /**
     * @return Collection<int, Route>
     */
    private function exportableRoutes(): Collection
    {
        return collect($this->router->getRoutes()->getRoutes())
            ->filter(fn (Route $route): bool => in_array(Request::METHOD_GET, $route->methods(), true))
            ->filter(fn (Route $route): bool => in_array('web', $route->gatherMiddleware(), true))
            ->filter(fn (Route $route): bool => $route->parameterNames() === [])
            ->filter(fn (Route $route): bool => ($route->defaults['static_export'] ?? true) === true)
            ->sortBy(fn (Route $route): string => $route->uri())
            ->values();
    }

    private function exportRoute(Route $route, string $outputDirectory): string
    {
        $uri = $route->uri() === '/' ? '' : $route->uri();
        $request = Request::create('/'.$uri, Request::METHOD_GET);
        $response = $this->kernel->handle($request);

        try {
            if (! $response->isSuccessful()) {
                throw new RuntimeException(sprintf(
                    'Route /%s returned HTTP %d.',
                    $uri,
                    $response->getStatusCode(),
                ));
            }

            $content = $response->getContent();

            if ($content === false) {
                throw new RuntimeException(sprintf('Route /%s returned an unreadable response.', $uri));
            }

            $destination = $uri === ''
                ? $outputDirectory.'/index.html'
                : $outputDirectory.'/'.$uri.'/index.html';

            $this->files->ensureDirectoryExists(dirname($destination));
            $this->files->put($destination, $content);

            return '/'.$uri;
        } finally {
            $this->kernel->terminate($request, $response);
        }
    }

    private function copyPublicAssets(string $outputDirectory): void
    {
        foreach ($this->files->allFiles(public_path()) as $file) {
            $relativePath = Str::after(
                $file->getPathname(),
                public_path().DIRECTORY_SEPARATOR,
            );

            if (in_array($relativePath, ['hot', 'index.php'], true)) {
                continue;
            }

            $destination = $outputDirectory.'/'.$relativePath;

            $this->files->ensureDirectoryExists(dirname($destination));
            $this->files->copy($file->getPathname(), $destination);
        }
    }
}
