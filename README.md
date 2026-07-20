# The Success Guide

This repository contains the website for *The Success Guide* by Edward Bjurstrom. It introduces the book and its practical approach to leadership, performance, and trust-based workplace cultures, while also providing information about Edward, his newsletter, and his coaching and speaking services.

The site uses Laravel and Blade during development, but its production output is static HTML. This keeps the application pleasant to maintain while allowing the published site to run entirely on GitHub Pages.

## Site structure

The public pages are defined in `routes/web.php`:

- `/` — book overview and reader resources
- `/about` — Edward's background and experience
- `/coaching` — coaching, consulting, and speaking services
- `/newsletter` — newsletter information and signup

Shared layout, header, footer, and call-to-action elements live in `resources/views/components`.

## Local development

Install the application and frontend dependencies:

```bash
composer install
npm install
cp .env.example .env
php artisan key:generate
```

Laravel Herd serves the project at `https://successguide.test`. Run Vite while editing frontend files:

```bash
npm run dev
```

Run the test suite with:

```bash
php artisan test --compact
```

## Static export

The `site:export` Artisan command renders every parameter-free `GET` route using the `web` middleware and writes the result to `dist`. Each route becomes a directory containing an `index.html` file, and public assets are copied alongside the generated pages.

Build the frontend and export the site with an explicit public URL:

```bash
npm run build
php artisan site:export --url=https://example.com
```

The public URL controls generated internal links and asset URLs. When `--url` is omitted, the exporter falls back to `APP_URL`:

```bash
APP_URL=https://example.com php artisan site:export
```

The output directory defaults to `dist` and can be changed with `--output`:

```bash
php artisan site:export --url=https://example.com --output=static-output
```

The core export behavior lives in `App\Actions\ExportStaticSite`; the Artisan command is intentionally a thin console adapter.

## GitHub Pages deployment

The `.github/workflows/pages.yml` workflow deploys the site whenever a change is pushed to `main`, and it can also be started manually from the Actions tab.

The workflow:

1. Configures GitHub Pages and obtains the repository's public base URL.
2. Installs PHP, Composer, Node.js, and npm dependencies.
3. Builds the Vite assets.
4. Runs `php artisan site:export`, passing the GitHub Pages base URL through `--url`.
5. Uploads `dist` as the Pages artifact and deploys it to the `github-pages` environment.

Before the first deployment, open the repository's **Settings → Pages** screen and select **GitHub Actions** as the publishing source. No committed build output or deployment branch is required.
