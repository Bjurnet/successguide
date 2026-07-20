<?php

use App\Actions\ExportStaticSite;

use function Pest\Laravel\mock;

it('delegates the export to the action', function () {
    mock(ExportStaticSite::class)
        ->shouldReceive('handle')
        ->once()
        ->with('static-output', 'https://example.com/successguide')
        ->andReturn(collect(['/', '/about']));

    $this->artisan('site:export', [
        '--output' => 'static-output',
        '--url' => 'https://example.com/successguide',
    ])
        ->expectsOutputToContain('Exported 2 routes to static-output')
        ->assertSuccessful();
});

it('reports expected export failures', function () {
    mock(ExportStaticSite::class)
        ->shouldReceive('handle')
        ->once()
        ->andThrow(new InvalidArgumentException('The output directory is invalid.'));

    $this->artisan('site:export')
        ->expectsOutputToContain('The output directory is invalid.')
        ->assertFailed();
});
