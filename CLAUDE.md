# CLAUDE.md

This file provides guidance to Claude Code (claude.ai/code) when working with code in this repository.

## Project Overview

**Otium** is a multi-page corporate website for a B2B financial services company in Bolivia. Built with Laravel 12 (server-rendered Blade templates) + Tailwind CSS v4 + Alpine.js. No API endpoints — all routes return Blade views.

## Commands

### Development
```bash
composer run dev        # Starts dev server, queue worker, log watcher, and Vite concurrently
npm run dev             # Vite watch mode only
```

### Build
```bash
npm run build           # Production Vite build (outputs to public/build/)
```

### Testing
```bash
composer run test       # Run all PHPUnit tests
php artisan test --filter=ExampleTest  # Run a single test
```

### Setup (fresh clone)
```bash
composer run setup      # Full project setup
```

### Code style
```bash
./vendor/bin/pint       # Laravel Pint PHP linter/formatter
```

## Architecture

### Routing → Views
All 8 routes in `routes/web.php` map directly to Blade views. Route names: `home`, `services.index`, `services.outsourcing`, `services.financial`, `services.audit`, `services.digital`, `services.legal`, `about`, `contact`.

### Languages
- The language comes from the URL (`app/Http/Middleware/SetLocale.php`): `/en/...` is English, everything else Spanish. No cookie or geolocation.
- English routes are named `en.` + the Spanish route name (`en.doing-business` ↔ `doing-business`). `lroute()` and `route_pair()` / `localized_urls()` in `app/helpers.php` use that convention for internal links, the language switcher and `hreflang` tags.
- English text lives in `lang/en.json` (keys are the Spanish strings). `/en` has its own view (`resources/views/en/home.blade.php`); the other English pages reuse the Spanish views.

### Hosting
- On the server the domain root is the project folder and a root `.htaccess` (not in the repo) rewrites to `public/`. In `public/.htaccess`, build redirect targets from the captured path (`$1`) or `%{THE_REQUEST}`, never `%{REQUEST_URI}` (it already contains `/public/`).

### Blade Layout System
- `resources/views/components/layout.blade.php` — master HTML shell
- `resources/views/components/header.blade.php` — nav with Alpine.js dropdown
- `resources/views/components/footer.blade.php` — footer
- Page views in `resources/views/` extend the layout component

### Frontend Stack
- **Tailwind CSS v4** — configured via `resources/css/app.css` (not `tailwind.config.js`)
- **Brand colors** defined as CSS variables in `app.css`: `--color-primary: #B3271A`, `--color-secondary: #C48273`, `--color-accent: #55B9C7`
- **Alpine.js** — handles interactive UI (nav dropdowns, etc.)
- **AOS** (Animate On Scroll) — scroll-triggered animations, initialized in `resources/js/app.js`

### Assets
- Static images live in `public/images/` (served directly, not through Vite)
- JS/CSS entry points: `resources/js/app.js` and `resources/css/app.css` (bundled by Vite)

### Database
SQLite in development (`database/database.sqlite`). Only default Laravel tables exist (users, cache, jobs) — no custom domain models. Tests use SQLite in-memory.

## Skills and design rules

Project skills live in `.claude/skills/` (sources and licenses in `.claude/skills/ATTRIBUTION.md`). They are knowledge tools: they don't change your role or pause the work, and they don't replace the stack above (no Next.js, no shadcn/ui, no Vercel).

| Skill | Use it for |
|---|---|
| `frontend-design` | Layout and visual design that doesn't look generic or AI-made |
| `humanizer` | Every piece of visible copy (Spanish included) |
| `seo-audit` | Before publishing, or when touching titles, meta, headings or schema |
| `web-design-guidelines` | UI and accessibility review (downloads its rules from GitHub when run) |
| `animate` → `emil-design-eng` | Any motion: transitions, Alpine `x-transition`, AOS |
| `find-animation-opportunities` | Proposing motion (read-only) |
| `review-animations` | Manual review of motion code (only when the user invokes it) |
| `vercel-react-best-practices` | Only if React/Next code is ever added; not for Blade |

Reference docs: `docs/performance-checklist.md` and `docs/accessibility-checklist.md`.

### Precedence when skills disagree

| Topic | Wins | Over |
|---|---|---|
| Motion (curves, durations, when not to animate) | `animate`, then `emil-design-eng` | `frontend-design/reference/motion-design.md`, any other skill |
| Copy tone and wording | Client decisions (formal "usted", "Otium", no promises like "garantizamos" / "en tiempo real") | `humanizer` |
| Visible text in general | `humanizer` | `frontend-design/reference/ux-writing.md` |
| Stack and components | This file (Blade + Alpine.js + Tailwind v4) | Any skill that assumes React, Next.js or shadcn/ui |
| SEO metadata | `seo-audit` | Generic advice in other skills |
| Accessibility | WCAG AA (`docs/accessibility-checklist.md`) | Visual preferences in any skill |

### Fixed rules

- Motion: never `ease-in` on UI; UI transitions under 300ms; never `scale(0)` (start from `scale(0.95)` + `opacity: 0`); never `transition: all` / `transition-all` — name the properties. Respect `prefers-reduced-motion`.
- Copy: run all visible text through `humanizer` before considering it done.
- Contrast: WCAG AA (4.5:1 body text, 3:1 large text and UI). `--color-accent` (#55B9C7) is 2.3:1 on white and `--color-secondary` (#C48273) is 3.1:1 — not for body text on light backgrounds.
