# Accessibility Checklist

WCAG AA requirements for every page. Use it when building or reviewing a page, and
before deploying. Adapted for this stack (Laravel Blade + Tailwind v4 + Alpine.js) from
[claude-webkit](https://github.com/Hainrixz/claude-webkit) (MIT).

---

## Semantic HTML

### Landmarks
The layout (`components/layout.blade.php`) already provides `<header>`, `<main>` and
`<footer>`. Inside a page:
```html
<main>
  <section> <!-- each major content area, starting with an h2 -->
</main>
```

### Headings
- One `<h1>` per page.
- In order: h1 → h2 → h3. Never skip levels.
- Each section starts with an `<h2>`; sub-sections use `<h3>`.
- Watch templates that repeat the title (e.g. a blog post rendering the title twice as h1).

### Lists
Use `<ul>` / `<ol>` for groups of related items (services, nav items, steps).

---

## Keyboard

### Tab order
- Every link, button and input is reachable with Tab.
- Tab order follows the visual order.
- Test: Tab through the whole page.

### Skip link
First focusable element of the page:
```html
<a href="#main-content"
   class="sr-only focus:not-sr-only focus:absolute focus:top-4 focus:left-4 focus:z-50 focus:bg-white focus:px-4 focus:py-2 focus:rounded">
  Saltar al contenido
</a>
...
<main id="main-content">
```

### Escape
Closes modals, dropdowns and the mobile menu. In Alpine:
```html
<div x-data="{ open: false }" @keydown.escape.window="open = false">
```

---

## Focus

### Focus-visible
Show a ring for keyboard users only:
```html
<button class="outline-none focus-visible:ring-2 focus-visible:ring-primary focus-visible:ring-offset-2">
```
Never remove the outline without a replacement.

### Focus trapping
When a modal or the mobile menu is open, Tab stays inside it.
- Alpine: add the `@alpinejs/focus` plugin and use `x-trap="open"`.
- Or mark the background content with the `inert` attribute while it's open.

---

## Color and contrast

### Minimum ratios (WCAG AA)
| Element | Ratio |
|---------|-------|
| Body text (under 18px) | 4.5:1 |
| Large text (18px+ bold, 24px+ regular) | 3:1 |
| UI components (icons, borders, inputs) | 3:1 |

### Brand colors to watch
- `--color-accent` (#55B9C7) on white is below 3:1: don't use it for text or thin icons
  on light backgrounds.
- `--color-secondary` (#C48273) on white is below 4.5:1: OK for large headings, not for
  body text.
- Text over photos needs an overlay dark enough to reach 4.5:1.

### Rules
- Never use color alone to convey information (an error also needs text or an icon).
- Check with Chrome DevTools → Elements → contrast, or Rendering → CSS Overview.

---

## Images and icons

- Informative images: `alt` describing what they show, in Spanish.
- Decorative images (backgrounds, textures): `alt=""`.
- Icon-only buttons need a label:
  ```html
  <button aria-label="Abrir menú"><svg aria-hidden="true">…</svg></button>
  ```
- Icons next to text: `aria-hidden="true"` on the SVG.
- Emojis used as icons are read aloud by screen readers. Use SVG icons with
  `aria-hidden="true"` instead.

---

## Forms

### Labels
Every input has a visible `<label>`. A placeholder is not a label.
```html
<label for="email" class="text-sm font-medium">Correo</label>
<input id="email" name="email" type="email" autocomplete="email">
```

### Errors
Connect the error to its input:
```html
<input id="email" aria-describedby="email-error" @error('email') aria-invalid="true" @enderror>
@error('email') <p id="email-error" class="text-sm text-red-700">{{ $message }}</p> @enderror
```

### Submission feedback
```html
<div aria-live="polite" role="status">
  @if (session('success')) <p>{{ session('success') }}</p> @endif
</div>
```

---

## Interactive states

Every button, link and form control handles: default, hover, focus (`focus-visible`),
active, disabled, loading (same size as default), error and success.

---

## Motion

About 35% of adults over 40 have some vestibular disorder. Respect their setting:

```css
@media (prefers-reduced-motion: reduce) {
  *, *::before, *::after {
    animation-duration: 0.01ms !important;
    transition-duration: 0.01ms !important;
  }
}
```
AOS: initialize with `disable: window.matchMedia('(prefers-reduced-motion: reduce)').matches`
so content is visible without the animation.

---

## Testing

### Every page
1. **Keyboard:** Tab through everything. Is everything reachable, in a logical order?
2. **Zoom:** 200% browser zoom. Does content reflow without being cut off?
3. **Headings:** h1 → h2 → h3 with no skipped levels.

### Before deploying
4. **Screen reader:** NVDA (Windows) or VoiceOver (macOS). Does the page make sense?
5. **Contrast:** Chrome DevTools → CSS Overview.
6. **Reduced motion:** turn on "reduce motion" in the OS and check that content still appears.
7. **axe DevTools:** free browser extension. Run a scan and fix what it reports.
