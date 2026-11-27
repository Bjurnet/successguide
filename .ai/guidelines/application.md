# Application Overview

- This repository is the public website for *The Success Guide* by Edward Bjurstrom. Its main concerns are the book, Edward's background, the newsletter, and coaching or speaking services.
- Treat the application as a static-first Laravel and Blade site. Avoid introducing database-backed or stateful behavior unless the user explicitly requests it.
- Public pages are defined as parameter-free `GET` routes using the `web` middleware in `routes/web.php`. Shared site chrome and calls to action belong in the existing Blade components.

# Static Export and Deployment

- `App\Actions\ExportStaticSite` owns static export behavior. Keep `App\Console\Commands\ExportStaticSite` as a thin input and output adapter.
- Run `npm run build` before `php artisan site:export` so the Vite manifest and compiled assets are available.
- Never hardcode the production origin in Blade views or export logic. Pass the public base URL with `php artisan site:export --url=https://example.com`; when omitted, the command intentionally falls back to `APP_URL`.
- The exporter writes route directories, HTML, and public assets to `dist` by default. `dist` is generated output and must remain untracked.
- `.github/workflows/pages.yml` is the deployment path. It builds the frontend, passes GitHub Pages' computed base URL to `site:export`, uploads `dist`, and deploys the Pages artifact on pushes to `main`.
- When adding a public page, keep it exportable without route parameters or update the export action and its tests to describe how finite parameter values are generated.

# Workflow

- Work directly on the `main` branch: commit and push there rather than to a feature branch. Pushing to `main` deploys the site.
- For small copy or text changes, skip writing and running tests. Tests are still expected for code, behavior, and structural changes.
