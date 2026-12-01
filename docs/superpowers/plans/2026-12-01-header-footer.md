# Header & Footer Redesign Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** A modern, shadcn-style sticky header (logo + nav + theme toggle + optional CTA, slide-in mobile sheet) and a multi-column footer (brand/contact column + columns from one Footer menu + bottom bar).

**Architecture:** Data lookups move into small helpers in `includes/core/site-frame.php` (testable). Markup moves into `partials/site-header.php` / `partials/site-footer.php`, included by `header.php` / `footer.php`. The existing menu JS (focus trap, Esc, focus restore, submenu toggles) and `TailPress_Nav_Walker` are reused; the mobile sheet is a CSS restyle plus a backdrop element.

**Tech Stack:** WordPress, PHP 8.2, ACF Pro (local JSON), Tailwind v4, vanilla JS.

**Spec:** `docs/superpowers/specs/2026-12-01-header-footer-design.md` (and the tokens/components from `docs/superpowers/specs/2026-12-01-components-library-design.md`)

## Global Constraints

- All colours from tokens (`bg-background`, `bg-popover`, `text-muted-foreground`, `border-border`, …); no literal colours outside `:root`/`.dark`.
- Menu locations unchanged: `primary` (depth 3), `footer` (now depth 2). No new menu locations.
- Without JS: primary nav and sub-menus remain reachable (existing `html:not(.js)` rules keep working).
- Escaping: `esc_html` text, `esc_url` URLs, `esc_attr` attributes; social SVGs stay through the existing `wp_kses` allow-list.
- Reuse `component('button', …)` for the CTA. No new dependencies.
- Single dark-mode toggle (header only); `[data-theme-toggle]` stays unique.
- Test command: in Local's site shell `npm test -- <filter>`; from a terminal use the long WP-CLI command in `docs/superpowers/plans/2026-12-01-components-library.md` ("Test command"). Run `npm run build` before tests that read CSS.

## Review Focus

1. Theme settings empty (fresh install): header shows site name, no CTA, footer brand column shows no empty contact rows/icons (tests in Tasks 1, 3).
2. Footer menu with top-level items that have no children: rendered as a plain link column heading without an empty list (test in Task 1).
3. CTA link with `target=_blank` keeps `rel="noopener noreferrer"` (button component already does; assert in Task 2).
4. Mobile sheet: Esc closes, focus returns to the menu button, background does not scroll (existing JS; manual check in Task 2).
5. Logo image missing alt text: falls back to site name as alt (test in Task 1).

---

### Task 1: Theme settings field + site-frame helpers

**Files:**
- Modify: `includes/acf-json/group_69a8235661b38.json` (add field `header_cta`, type `link`, return_format `array`, key `field_tp_header_cta`, label "Header button", placed after `logo`)
- Create: `includes/core/site-frame.php`, `tests/site-frame-test.php`

**Interfaces — Produces:**
- `tailpress_site_logo(string $class = ''): string` — `<img>` from option `logo` (ID) via `wp_get_attachment_image($id, 'medium', false, ['class' => $class, 'alt' => <attachment alt ?: site name>])`, or `''` when unset.
- `tailpress_header_cta(): ?array` — option `header_cta` when it has a non-empty `url`, else `null`.
- `tailpress_footer_columns(): array<int, array{title: string, url: string, links: array<int, array{title: string, url: string, target: string}>}>` — from the menu assigned to location `footer` (`get_nav_menu_locations()` + `wp_get_nav_menu_items()`), top-level items in menu order, children grouped under their parent; `[]` when no menu is assigned.
- `tailpress_contact_details(): array<int, array{type: 'address'|'mail'|'phone', label: string, href: ?string}>` — only non-empty options; `mail` → `mailto:` (`antispambot`), `phone` → `tel:` with non-digits except `+` stripped, `address` → `href` null.

- [ ] **Step 1: Write `tests/site-frame-test.php`** — save and restore any existing option values and footer menu location around the test. Assert:
  - no logo option → `tailpress_site_logo() === ''`; with an image attachment ID (create a temp attachment if none, delete after) → contains `<img` and `alt="`; attachment without alt → alt equals `get_bloginfo('name')`.
  - `tailpress_header_cta()` is `null` for unset and for `['url' => '']`; returns the array when `url` set.
  - create a temp nav menu "TP Footer Test" with items A (children A1, A2) and B (no children), assign to `footer`: `tailpress_footer_columns()` has 2 columns in order, A has 2 links in order, B has `links === []`; delete menu after; unassigned → `[]`.
  - contact: only `mail` set → one entry, `href` starts with `mailto:`; phone `+45 12 34 56 78` → `href === 'tel:+4512345678'`; nothing set → `[]`.
- [ ] **Step 2: Run** `npm test -- site-frame` — Expected: FAIL (undefined functions).
- [ ] **Step 3: Implement** `includes/core/site-frame.php` (guard each with `function_exists`) and add the `header_cta` field to the JSON.
- [ ] **Step 4: Run** `npm test -- site-frame` then full suite — Expected: all pass.
- [ ] **Step 5: Commit** — `feat: site frame helpers and header button setting`

---

### Task 2: Header + mobile sheet

**Files:**
- Create: `partials/site-header.php`, `tests/site-header-test.php`
- Modify: `header.php` (keep doctype/head/body/`<main>`; replace the `<header>` block with `get_template_part('partials/site-header')`), `assets/styles/main.css` (menu/toggle/overlay rules), `assets/scripts/main.js` (backdrop click closes; otherwise reuse), `includes/extend/nav-walker.php` only if markup needs it

**Interfaces — Consumes:** `tailpress_site_logo()`, `tailpress_header_cta()` (Task 1); `component('button', ['acf_link' => …, 'size' => 'sm'])`.

Layout (spec): `<header class="site-header sticky top-0 z-40 border-b bg-background/80 backdrop-blur supports-[backdrop-filter]:bg-background/60">` → container `max-w-6xl h-16 flex items-center gap-6`: logo link (logo or site name, `aria-label` = site name when logo) · `<nav id="site-menu">` inline on `lg` (links `text-sm font-medium text-muted-foreground hover:text-foreground`, current item `text-foreground`) · `ml-auto` group: theme toggle (visible all sizes, ghost icon button styling `size-9 rounded-md`), CTA (hidden below `sm`, also rendered at the bottom of the mobile sheet), menu button (`lg:hidden`).
Dropdowns on `lg`: `bg-popover text-popover-foreground border rounded-md shadow-md p-1 min-w-48`, items `rounded-sm px-3 py-2 text-sm hover:bg-accent hover:text-accent-foreground`.
Mobile (< `lg`): `#site-menu` becomes a right-side sheet (`fixed inset-y-0 right-0 w-full max-w-sm bg-background border-l shadow-lg`, translate-x transition, `motion-reduce` no transition) with header row (logo + close button), nav list (`text-base`, sub-menus as indented expandable rows via existing `.submenu-toggle`), CTA full-width at the bottom; a sibling backdrop `<div class="site-menu-backdrop" data-menu-backdrop hidden>` (`fixed inset-0 bg-foreground/40`) shown when `data-menu-open="true"`; clicking it calls `closeMenu()`. `#site-menu` gets `role="dialog" aria-modal="true" aria-label` only while open on mobile (set in `setMenuState`).

- [ ] **Step 1: Write `tests/site-header-test.php`** (render with `ob_start(); get_template_part('partials/site-header'); $h = ob_get_clean();`, saving/restoring options):
  - no logo → contains site name text inside the home link; with logo → contains `<img`.
  - no CTA → no `component-button` in output; CTA `['url' => 'https://example.com', 'title' => 'Get in touch', 'target' => '_blank']` → `component-button` appears and `rel="noopener noreferrer"` present; its label appears twice (desktop + sheet) or once with responsive classes — assert `>= 1` and `Get in touch` present.
  - exactly one `data-theme-toggle`; contains `id="site-menu"`, `data-menu-backdrop`, `aria-controls="site-menu"`, `sticky`.
  - no hardcoded colours (same regex as `tests/tokens-test.php`) in `partials/site-header.php` and `header.php`.
- [ ] **Step 2: Run** `npm test -- site-header` — Expected: FAIL.
- [ ] **Step 3: Implement** partial, `header.php` change, CSS (replace the old overlay/panel rules; keep `html:not(.js)` fallbacks working: without JS the nav renders as a stacked list below the header bar on mobile), JS backdrop + dialog attributes.
- [ ] **Step 4: Run** `npm run build && npm test` — Expected: all pass.
- [ ] **Step 5: Manual check** (local site): desktop dropdown hover/keyboard; mobile sheet open, Tab trap, Esc, backdrop click, focus return; dark mode; JS disabled.
- [ ] **Step 6: Commit** — `feat: modern sticky header with mobile sheet`

---

### Task 3: Footer

**Files:**
- Create: `partials/site-footer.php`, `tests/site-footer-test.php`
- Modify: `footer.php` (keep `</main>`, `wp_footer()`, closing tags; replace `<footer>` block with `get_template_part('partials/site-footer')`), `assets/styles/main.css` (remove old `.footer-*` rules no longer used)

**Interfaces — Consumes:** `tailpress_site_logo()`, `tailpress_footer_columns()`, `tailpress_contact_details()` (Task 1). Social links logic moves from `footer.php` into the partial unchanged (same option names, labels, icons, `wp_kses` allow-list).

Layout: `<footer class="site-footer border-t bg-background">` → container `max-w-6xl px-6 py-12 grid gap-10 md:grid-cols-[2fr_repeat(auto-fit,minmax(10rem,1fr))]` (builder may pick equivalent responsive grid): brand column (logo or site name; tagline `text-sm text-muted-foreground` only if non-empty; `<address class="not-italic">` list of contact entries, links `hover:text-foreground`; social icon buttons `size-9 rounded-md border hover:bg-accent`) · one `<nav aria-labelledby>` per footer column with `<h2 class="text-sm font-semibold">` (linked if the item URL is not `#`/empty) and `<ul>` of links `text-sm text-muted-foreground hover:text-foreground`; no `<ul>` when `links` is empty. Bottom bar: `border-t` row, `© {year} {site name}. All rights reserved.` `text-sm text-muted-foreground`.

- [ ] **Step 1: Write `tests/site-footer-test.php`** (same render/save/restore approach; temp footer menu as in Task 1):
  - with menu A(A1,A2), B: two `<h2`, A1 and A2 links present, exactly one `<ul` inside B's nav (none) — assert count of column `<ul` equals 1.
  - no menu assigned → no column `<nav`; brand column still renders site name.
  - contact only `mail` → one `mailto:` link, no `tel:`; nothing set → no `<address`.
  - socials: none set → no `footer-socials`; `social_ig` set → one link with `target="_blank"` and sr-only label `Instagram`.
  - tagline set (`update_option('blogdescription', …)`, restore after) → appears; empty → no empty `<p`.
  - copyright contains current year; no hardcoded colours in `partials/site-footer.php` / `footer.php`.
- [ ] **Step 2: Run** `npm test -- site-footer` — Expected: FAIL.
- [ ] **Step 3: Implement** partial, `footer.php` change (`depth` 2), CSS cleanup.
- [ ] **Step 4: Run** `npm run build && npm test` — Expected: all pass; `php -l` on changed PHP files clean.
- [ ] **Step 5: Commit** — `feat: multi-column footer from one menu`
