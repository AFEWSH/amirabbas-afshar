# Architecture

One Laravel application serves Blade public pages and a Filament admin panel. Both use the same database, Eloquent models, migrations, validation, Laravel Storage, and Vite assets. Tailwind styles the public site; a native HTML disclosure handles the mobile menu. Livewire powers the public contact dialog and Filament interactions. The contact form also retains a conventional POST fallback with redirect feedback.

The public Blade layout includes a shared notification component. Livewire components can call `$this->dispatch('site-notify', type: 'success', message: __('Changes saved.'))`. Browser code can dispatch the same event on `window` with `new CustomEvent('site-notify', { detail: { type: 'success', message } })`. Supported types are `success`, `info`, and `error`. Messages display as text. Success and info notifications dismiss automatically, and errors stay visible until dismissed.

## Application shape

- Public routes: Persian `/`, `/projects`, `/projects/{slug}`, `/blog`, `/blog/{slug}` and matching English routes under `/en`; contact submission has both locale routes. Resume downloads remain at `/resume/{language}` and `/sitemap.xml` is at the root.
- Public pages emit page-specific title, description, canonical and sharing metadata. Translated route pairs emit reciprocal `hreflang` links. The sitemap includes both language home/list URLs, published English details, and translated Persian details; robots.txt advertises it. The configured default sharing image is served through a checked route from private storage.
- Controllers handle page queries and explicit download/submission actions; Blade views/components render content.
- Filament resources manage collections. Filament pages manage singleton profile/site settings and resume files.
- Eloquent relationships handle categories, technologies, images, and content. Published scopes and route lookup prevent draft exposure.
- Service details use the public Blade layout and locale routing to display the service introduction and published package catalog. Package links preselect a package on the dedicated configuration page. The configurator posts selections to the same Laravel controller for estimate updates and inquiries. The server resolves prerequisites and calculates the current estimate. The browser keeps only the last valid configuration in session storage. The existing Contact Messages panel receives the saved estimate and inquiry status.
- Contact messages persist in the database. Apply validation, Laravel rate limiting, and a honeypot field; no mail dependency initially.
- Uploaded images and resumes use Laravel Storage. Validate MIME, size, and image dimensions; downloads are served through controlled routes. Project and article images use private local disks and routes that verify their parent content is published. Resume PDFs use a private disk, verified signature, and controlled download route. Project long-form fields are plain text and escaped in Blade. Article content uses Filament's rich editor with attachments disabled and is rendered through Filament's sanitized `RichContentRenderer`.
- Public UI strings use Laravel translations. Persian routes set `fa` and RTL; English routes set `en` and LTR. Public Eloquent text fields have nullable Persian counterparts; untranslated primary records are hidden from Persian listings/details. Filament admin remains English.

## Version decision

Observed on 2026-10-17: PHP 8.4.26, Composer 2.9.5, Node 22.22.3, npm 12.2.0, and MariaDB client 10.11.14. Phase 1 must confirm the actual database server and check current stable compatibility before pinning Laravel, Livewire, Filament, and Tailwind versions. Do not upgrade the operating system automatically.

Phase 1 installed Laravel 13.37.0, Livewire 4.4.7, Filament 5.10.2, Tailwind 4, and Vite 8.3.4. The application defaults to the MySQL driver; the local server cannot be reached from the Codex sandbox, so live MySQL migration remains unverified.

## Simplicity choices

No repository layer or service layer for CRUD. No public API, separate frontend, caching infrastructure, or custom permissions framework. A single admin identity is authorized explicitly for Filament access.
