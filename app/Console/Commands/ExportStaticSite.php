<?php

namespace App\Console\Commands;

use App\Actions\ExportStaticSite as ExportStaticSiteAction;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use InvalidArgumentException;
use RuntimeException;

#[Signature('site:export {--output=dist : The project-relative export directory} {--url= : The public base URL for generated links}')]
#[Description('Export the public web routes and assets as a static site')]
class ExportStaticSite extends Command
{
    public function __construct(
        private readonly ExportStaticSiteAction $exportStaticSite,
    ) {
        parent::__construct();
    }

    public function handle(): int
    {
        $outputDirectory = (string) $this->option('output');
        $siteUrl = $this->option('url');
        $siteUrl = is_string($siteUrl) && $siteUrl !== '' ? $siteUrl : null;

        try {
            $exportedRoutes = $this->exportStaticSite->handle($outputDirectory, $siteUrl);
        } catch (InvalidArgumentException|RuntimeException $exception) {
            $this->components->error($exception->getMessage());

            return self::FAILURE;
        }

        $exportedRoutes->each(
            fn (string $uri) => $this->components->twoColumnDetail($uri, '<fg=green;options=bold>DONE</>'),
        );

        $this->components->info(sprintf(
            'Exported %d routes to %s.',
            $exportedRoutes->count(),
            $outputDirectory,
        ));

        return self::SUCCESS;
    }
}
