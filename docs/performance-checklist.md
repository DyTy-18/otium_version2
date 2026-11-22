# Performance Checklist

Targets and techniques for fast pages. Use it when building or reviewing a page, and
before deploying. Adapted for this stack (Laravel Blade + Tailwind v4 + Alpine.js + AOS,
bundled by Vite) from [claude-webkit](https://github.com/Hainrixz/claude-webkit) (MIT).

---

## Core Web Vitals Targets

| Metric | Target | What it measures |
|--------|--------|-----------------|
| **LCP** (Largest Contentful Paint) | < 2.5s | How fast the main content loads |
| **INP** (Interaction to Next Paint) | < 200ms | How fast the page responds to clicks |
| **CLS** (Cumulative Layout Shift) | < 0.1 | How much the page jumps while loading |

Measure on mobile at https://pagespeed.web.dev before and after a change.

### LCP
- The hero image (usually the LCP element) gets `fetchpriority="high"` and **no**
  `loading="lazy"`.
- Don't hide the hero headline behind an AOS animation: it delays LCP until JS runs.
- Server response: run `php artisan optimize` in production (config, routes, views cached).

### INP
- Keep Alpine handlers small: no heavy work inside `@click`.
- Avoid long tasks on load (big inline scripts, many AOS elements at once).

### CLS
- Every `<img>` has `width` and `height` (the real pixel size; CSS can still resize it).
- Don't inject content above existing content after load (banners, popups).
- Reserve space for dynamic content with `min-height` or `aspect-ratio`.

---

## Fonts

Fonts load from Google Fonts in `resources/views/components/layout.blade.php`.

- Load only the weights actually used. Each weight is another file.
- Keep `display=swap` in the URL so text shows immediately with the fallback font.
- Keep the `preconnect` to `fonts.googleapis.com` and `fonts.gstatic.com`.

---

## Images

Static images live in `public/images/` and are served as-is (Vite doesn't touch them),
so they must be optimized before committing.

```html
<!-- Above the fold: load first -->
<img src="/images/otium/hero/hero2.webp" alt="" width="1448" height="1086"
     fetchpriority="high" class="w-full h-full object-cover">

<!-- Below the fold: lazy -->
<img src="/images/otium/carousel/outsourcung_contable.webp" alt="Descripción"
     width="1600" height="873" loading="lazy" class="w-full h-full object-cover">
```

- Use WebP. Max ~1600px wide for content images, ~1920px for full-width heroes.
- Targets: < 200 KB per content image, < 300 KB for a hero, OG image 1200 × 630 JPG.
- `App\Support\WebpImage` converts with GD. Blog covers are converted automatically on
  upload; `php artisan posts:webp` converts covers already stored.
- Decorative images use `alt=""`.

---

## JavaScript

- Alpine.js loads with `defer`. Keep it that way.
- Don't add libraries for things CSS or Alpine already do.
- Third-party scripts (analytics, chat widgets) load with `defer` or after
  interaction, never render-blocking in `<head>`.

---

## CSS

- Tailwind v4 only emits the classes it finds in the templates. Classes built by string
  concatenation in PHP/JS won't be detected; write class names in full.
- Avoid `transition: all` / Tailwind `transition-all`. Name the properties
  (`transition-[transform,opacity]`, `transition-colors`).
- For long pages, `content-visibility: auto` on sections far below the fold:
  ```css
  .section-below-fold {
    content-visibility: auto;
    contain-intrinsic-size: 0 600px; /* estimated height */
  }
  ```

---

## Caching (production)

- `php artisan optimize` after each deploy.
- Long cache headers for `/build/*` (hashed file names) and `/images/*`.
- Enable the hosting CDN cache for static files.

---

## Before deploying

```bash
npm run build
composer run test
```

Check:
- The build finishes without errors or warnings.
- No image over the targets above (`find public/images -size +300k`).
- PageSpeed (mobile) on the home page and one service page.
