# Components Library & shadcn Design System Implementation Plan

> **For agentic workers:** REQUIRED SUB-SKILL: Use superpowers:subagent-driven-development (recommended) or superpowers:executing-plans to implement this plan task-by-task. Steps use checkbox (`- [ ]`) syntax for tracking.

**Goal:** One token-driven shadcn-style design system for TailPress, three new components (accordion, text-media, carousel), restyled button/card/hero, ACF blocks for five of them, and a self-documenting Components page.

**Architecture:** Tokens live as CSS variables in `assets/styles/main.css`, exposed to Tailwind via `@theme inline` and to the editor via `theme.json`. Components stay in the existing `partials/components/<name>/` config+template runtime; ACF blocks are thin field→args mappers. The Components page template discovers `<name>-docs.php` files and renders preview + generated code from the same example args.

**Tech Stack:** WordPress, PHP 8.2, ACF Pro (local JSON), Tailwind v4 (PostCSS via gulp), vanilla JS.

**Spec:** `docs/superpowers/specs/2026-12-01-components-library-design.md`

## Global Constraints

- No new npm or PHP dependencies. No slider library. No carousel autoplay.
- All colours in components, templates and `main.css` rules come from tokens; the only literal colour values are inside the `:root` / `.dark` token definitions.
- Token names (exact): `--background --foreground --card --card-foreground --popover --popover-foreground --primary --primary-foreground --secondary --secondary-foreground --muted --muted-foreground --accent --accent-foreground --destructive --border --input --ring --radius`.
- `--primary` is the brand colour: light `#2563eb` expressed as oklch, `--primary-foreground` white; dark mode a lighter blue of the same hue. `--ring` follows `--primary`. All other tokens: shadcn neutral defaults.
- Existing callers keep working: button `variant` `primary`|`secondary`|`ghost`, `size` `sm`|`md`|`lg`; all current card/hero args; `blocks/example`.
- Everything works without JS; JS only enhances (`html.js` class is set by `main.js`).
- Escaping per `docs/components.md`: `esc_html` text, `esc_url` URLs, `wp_kses_post` rich content.
- Keep `component-<name>` / `component-<name>__<part>` hook classes on every component.
- After code changes run `graphify update .` if `graphify` is available.

**Test command** (referred to below as `TP_TEST`). In Local's "Open site shell": `npm test -- <filter>` (script runs `wp eval-file tests/run.php`). From a plain terminal on this machine:

```bash
"$HOME/Library/Application Support/Local/lightning-services/php-8.2.29+0/bin/darwin-arm64/bin/php" \
  -d "mysqli.default_socket=$HOME/Library/Application Support/Local/run/C_0UzUOy9/mysql/mysqld.sock" \
  /Applications/Local.app/Contents/Resources/extraResources/bin/wp-cli/wp-cli.phar \
  --path="/Users/lassebuus/Local Sites/tailpress/app/public" eval-file tests/run.php <filter>
```

Run from the theme directory; the Local site must be running. `<filter>` runs only `tests/<filter>-test.php`.

## Review Focus

1. Two single-mode accordions on one page must not close each other — `name` must be unique per instance (test in Task 4).
2. Carousel with 0 items renders nothing; with 1 item renders no prev/next buttons (test in Task 6).
3. Unknown button `variant`/`size` falls back to `default`/`md` instead of emitting a broken class (test in Task 2).
4. Example strings containing `'`, `\` or `</script>` must produce valid PHP in the code view and be HTML-escaped on the page (test in Task 8).
5. `?component=` with an unknown or hostile value shows the overview, never a PHP notice or reflected markup (test in Task 10).

---

### Task 1: Test harness + design tokens + theme chrome

**Files:**
- Create: `tests/run.php`, `tests/tokens-test.php`
- Modify: `package.json` (add `"test": "wp eval-file tests/run.php"`), `.github/workflows/release.yml` (add `--exclude='tests'` beside `--exclude='docs'`)
- Modify: `assets/styles/main.css`, `theme.json`, `header.php`, `footer.php`, `404.php`, `index.php`, `partials/*.php`, `templates/block-preview.php`

**Interfaces:**
- Produces: `tp_assert(bool $condition, string $message): void`, `tp_assert_contains(string $needle, string $haystack, string $message): void`, `tp_assert_not_contains(...)` same shape — defined in `tests/run.php`, used by every later test file. Tailwind utilities `bg-background text-foreground bg-card text-card-foreground bg-primary text-primary-foreground bg-secondary text-secondary-foreground bg-muted text-muted-foreground bg-accent text-accent-foreground bg-destructive border-border border-input ring-ring rounded-sm|md|lg|xl`.

- [ ] **Step 1: Write `tests/run.php`** — defines the assert helpers (count failures in a global, print `✗ message` on failure), includes `tests/{$args[0]}-test.php` if a filter is given else every `tests/*-test.php`, prints `N passed, M failed`, and calls `WP_CLI::halt($failures ? 1 : 0)`.

- [ ] **Step 2: Write `tests/tokens-test.php`**

```php
$theme = json_decode(file_get_contents(get_template_directory() . '/theme.json'), true);
$palette = array_column($theme['settings']['color']['palette'], 'color', 'slug');
tp_assert($palette['primary'] === 'var(--primary)', 'primary slug → --primary');
tp_assert($palette['accent'] === 'var(--primary)', 'accent slug → --primary');
tp_assert($palette['muted'] === 'var(--muted-foreground)', 'muted slug → --muted-foreground');
tp_assert($palette['surface'] === 'var(--primary-foreground)', 'surface slug → --primary-foreground');
foreach (['background', 'foreground', 'border', 'destructive'] as $slug) {
    tp_assert(($palette[$slug] ?? '') === "var(--{$slug})", "{$slug} slug present");
}
$css = file_get_contents(get_template_directory() . '/dist/styles/main.min.css');
foreach (['--primary', '--muted-foreground', '--radius', '.bg-primary', '.text-muted-foreground', '.border-border'] as $needle) {
    tp_assert_contains($needle, $css, "built css has {$needle}");
}
$hardcoded = '/\b(slate|gray|zinc|neutral)-\d{2,3}\b|!text-|#[0-9a-fA-F]{3,6}\b/';
foreach (['header.php', 'footer.php', '404.php', 'index.php', 'templates/block-preview.php'] as $file) {
    tp_assert(!preg_match($hardcoded, file_get_contents(get_template_directory() . "/{$file}")), "{$file} has no hardcoded colours");
}
```

- [ ] **Step 3: Run** `npm run build && TP_TEST tokens` — Expected: FAIL on palette and css assertions.

- [ ] **Step 4: Implement tokens in `main.css`** — `:root` and `.dark` blocks with the token set (Global Constraints); `@theme inline` mapping `--color-<token>: var(--<token>)` for every colour token and `--radius-sm: calc(var(--radius) - 4px)`, `--radius-md: calc(var(--radius) - 2px)`, `--radius-lg: var(--radius)`, `--radius-xl: calc(var(--radius) + 4px)`; `--radius: 0.625rem`; base layer `* { border-color: var(--border) }`, `body { background: var(--background); color: var(--foreground) }`. Remove `--tp-radius`; rewrite every literal colour in existing rules (menu/toggle/focus) to `var(--…)`.

- [ ] **Step 5: Update `theme.json` palette** to the eight slugs asserted in Step 2 (names: Primary, Accent, Muted, Surface, Background, Foreground, Border, Destructive).

- [ ] **Step 6: Sweep chrome templates** — replace `slate-*`/`white`/`dark:` colour pairs with token utilities (e.g. `border-slate-200 bg-white dark:border-slate-800 dark:bg-slate-950` → `border-border bg-background`; `text-slate-600 dark:text-slate-400` → `text-muted-foreground`). `dark:` colour variants become unnecessary — tokens flip.

- [ ] **Step 7: Run** `npm run build && TP_TEST tokens` — Expected: all pass. Load the site in light and dark: header, footer, menu overlay readable.

- [ ] **Step 8: Commit** — `feat: shadcn design tokens as single style source`

---

### Task 2: Button restyle

**Files:**
- Modify: `partials/components/button/button-config.php`
- Create: `tests/button-test.php`

**Interfaces:**
- Produces: `component('button', ['label', 'href'?, 'variant' => default|primary|secondary|outline|ghost|destructive|link, 'size' => sm|md|lg|icon, 'acf_link'?, 'target'?, 'rel'?, 'type'?, 'class'?])`. Used by hero, card, text-media, carousel, blocks.

- [ ] **Step 1: Write `tests/button-test.php`**

```php
$html = (string) component('button', ['label' => 'Go', 'href' => '/x']);
tp_assert_contains('bg-primary', $html, 'default variant uses primary');
tp_assert_contains('component-button--default', $html, 'default modifier class');
tp_assert_contains('h-9', $html, 'md size height');
tp_assert_not_contains('!text-white', $html, 'no important overrides');
tp_assert_contains('bg-primary', (string) component('button', ['label' => 'Go', 'variant' => 'primary']), 'primary aliases default');
tp_assert_contains('border-input', (string) component('button', ['label' => 'Go', 'variant' => 'outline']), 'outline variant');
tp_assert_contains('bg-destructive', (string) component('button', ['label' => 'Go', 'variant' => 'destructive']), 'destructive variant');
tp_assert_contains('underline-offset-4', (string) component('button', ['label' => 'Go', 'variant' => 'link']), 'link variant');
$bogus = (string) component('button', ['label' => 'Go', 'variant' => 'nope', 'size' => 'huge']);
tp_assert_contains('component-button--default', $bogus, 'unknown variant falls back to default');
tp_assert_contains('h-9', $bogus, 'unknown size falls back to md');
tp_assert_contains('rel="noopener noreferrer"', (string) component('button', ['label' => 'Go', 'href' => '/x', 'target' => '_blank']), 'blank target keeps rel');
tp_assert(trim((string) component('button', [])) === '', 'no label renders nothing');
```

- [ ] **Step 2: Run** `TP_TEST button` — Expected: FAIL (`bg-primary` missing).

- [ ] **Step 3: Implement** — in config, `$variants` and `$sizes` maps (shadcn button classes); normalise `primary`→`default` and unknown keys to `default`/`md` *before* building modifier classes. Base classes: `inline-flex items-center justify-center gap-2 whitespace-nowrap rounded-md text-sm font-medium no-underline transition-colors focus-visible:outline-none focus-visible:ring-2 focus-visible:ring-ring focus-visible:ring-offset-2 ring-offset-background disabled:pointer-events-none disabled:opacity-50`. Sizes: `sm` `h-8 px-3 text-xs`, `md` `h-9 px-4 py-2`, `lg` `h-10 px-6`, `icon` `size-9`. Delete the old hardcoded string.

- [ ] **Step 4: Run** `TP_TEST button` — Expected: PASS.

- [ ] **Step 5: Commit** — `feat(button): shadcn variants and sizes`

---

### Task 3: Card, hero, content and example block restyle

**Files:**
- Modify: `partials/components/card/card-config.php`, `card.php`, `partials/components/hero/hero-config.php`, `hero.php`, `partials/components/content/*`, `blocks/example/example.php`, `blocks/example/example.scss`
- Create: `tests/card-hero-test.php`

**Interfaces:**
- Consumes: button (Task 2).
- Produces: card args unchanged (`post, title, description, image_id, image, image_size, href, acf_link, button, before_title, after_title, actions, class`); hero args unchanged (`kicker, title, title_level, description, background_image_id, image_id, image, image_size, actions, align` — `align` accepts `left`|`center`).

- [ ] **Step 1: Write `tests/card-hero-test.php`** — assert card root has `rounded-xl border bg-card text-card-foreground shadow-sm`; card renders `component-card__header`, `component-card__content`, `component-card__footer` (footer only when `button`/`actions` given); `component('card', ['post' => <id of any published post>])` still fills title + permalink; hero with `kicker` renders `component-hero__kicker` containing `rounded-full`; hero `align => 'center'` adds `text-center`; hero with `image_id` adds `lg:grid-cols-2`; hero `actions` render two `component-button`; no file in `partials/components/{card,hero,content}` or `blocks/example` matches the hardcoded-colour regex from Task 1.

- [ ] **Step 2: Run** `TP_TEST card-hero` — Expected: FAIL.

- [ ] **Step 3: Implement card** — shadcn structure: optional edge-to-edge image (`overflow-hidden` on root, image `aspect-video w-full object-cover`), header (`flex flex-col gap-1.5 p-6`, title `font-semibold leading-none`, description `text-sm text-muted-foreground`), content (`before_title`/`after_title` slots stay where they are today relative to title), footer (`flex items-center gap-2 p-6 pt-0`) for `button` + `actions`.

- [ ] **Step 4: Implement hero** — kicker as pill (`inline-flex rounded-full border px-3 py-1 text-xs font-medium text-muted-foreground`), title `text-4xl font-bold tracking-tight lg:text-5xl`, description `text-lg text-muted-foreground`, actions `flex flex-wrap gap-2`. With image: `grid gap-10 lg:grid-cols-2 items-center`, image `rounded-xl border`. Background image keeps current behaviour.

- [ ] **Step 5: Move content component and example block onto tokens** (replace `border-slate-200` etc. with `border`/token utilities). No redesign.

- [ ] **Step 6: Run** `npm run build && TP_TEST` — Expected: all tests pass. Check the example block on the front end.

- [ ] **Step 7: Commit** — `feat: shadcn card and hero, token sweep of content and example`

---

### Task 4: Accordion component

**Files:**
- Create: `partials/components/accordion/accordion-config.php`, `accordion.php`, `tests/accordion-test.php`
- Modify: `assets/styles/main.css` (chevron rotation + animation)

**Interfaces:**
- Produces: `component('accordion', ['items' => [['title' => string, 'content' => html]], 'type' => 'single'|'multiple', 'open' => int|null, 'title_level' => int(default 3)])`.

- [ ] **Step 1: Write `tests/accordion-test.php`**

```php
$items = [['title' => 'One', 'content' => '<p>A</p>'], ['title' => 'Two', 'content' => '<script>x</script><p>B</p>']];
$a = (string) component('accordion', ['items' => $items]);
$b = (string) component('accordion', ['items' => $items]);
tp_assert(substr_count($a, '<details') === 2, 'one details per item');
preg_match('/name="([^"]+)"/', $a, $ma); preg_match('/name="([^"]+)"/', $b, $mb);
tp_assert(!empty($ma[1]) && $ma[1] !== ($mb[1] ?? ''), 'single mode: unique name per instance');
tp_assert_not_contains('name="', (string) component('accordion', ['items' => $items, 'type' => 'multiple']), 'multiple mode: no name');
tp_assert(substr_count((string) component('accordion', ['items' => $items, 'open' => 1]), ' open') === 1, 'open index opens one item');
tp_assert_not_contains('<script>', $a, 'content sanitised');
tp_assert_contains('<h3', $a, 'default title level 3');
tp_assert(trim((string) component('accordion', ['items' => []])) === '', 'no items renders nothing');
```

- [ ] **Step 2: Run** `TP_TEST accordion` — Expected: FAIL (component missing → empty output).

- [ ] **Step 3: Implement** — instance name via `wp_unique_id('tp-accordion-')` in config (only for `single`); skip items with empty title. Each item: `<details class="component-accordion__item border-b" [name] [open]><summary class="component-accordion__trigger flex items-center justify-between py-4 text-sm font-medium hover:underline cursor-pointer list-none"><hN class="m-0 text-sm font-medium">…</hN><svg chevron/></summary><div class="component-accordion__content pb-4 text-sm text-muted-foreground">…</div></details>`. CSS: hide default marker, rotate chevron on `[open]`, `@supports (interpolate-size: allow-keywords)` animate `::details-content` height.

- [ ] **Step 4: Run** `TP_TEST accordion` — Expected: PASS. Manually: Enter/Space toggles; single mode closes siblings.

- [ ] **Step 5: Commit** — `feat: accordion component`

---

### Task 5: Text-media component

**Files:**
- Create: `partials/components/text-media/text-media-config.php`, `text-media.php`, `tests/text-media-test.php`

**Interfaces:**
- Consumes: button (Task 2), `component_image_id()` (existing).
- Produces: `component('text-media', ['kicker', 'title', 'title_level' => 2, 'content' => html, 'image' => int|ACF array, 'image_size' => 'large', 'media_position' => 'left'|'right', 'actions' => [button args]])`.

- [ ] **Step 1: Write `tests/text-media-test.php`** — with any image attachment ID (`get_posts(['post_type'=>'attachment','post_mime_type'=>'image','numberposts'=>1,'fields'=>'ids'])`, skip image asserts if none): renders `<img`; `media_position => 'left'` adds `md:order-first` on the media wrapper, `right` does not; text column comes first in source order in both cases; `title_level => 3` renders `<h3`; `content` with `<script>` is stripped; actions render `component-button`; no image → no `<figure`; unknown `media_position` behaves as `right`.

- [ ] **Step 2: Run** `TP_TEST text-media` — Expected: FAIL.

- [ ] **Step 3: Implement** — root `grid gap-8 md:grid-cols-2 md:items-center`; text column kicker (same pill as hero), title `text-3xl font-bold tracking-tight`, content `text-muted-foreground` (prose spacing), actions `flex flex-wrap gap-2`; media `figure` with image `rounded-xl border w-full h-auto`.

- [ ] **Step 4: Run** `TP_TEST text-media` — Expected: PASS.

- [ ] **Step 5: Commit** — `feat: text-media component`

---

### Task 6: Carousel component + script

**Files:**
- Create: `partials/components/carousel/carousel-config.php`, `carousel.php`, `tests/carousel-test.php`
- Modify: `assets/scripts/main.js`, `assets/styles/main.css` (hide controls when `html:not(.js)`)

**Interfaces:**
- Consumes: card (Task 3), button classes (Task 2) for the controls.
- Produces: `component('carousel', ['items' => [ComponentView|card args array], 'per_view' => 1|2|3, 'label' => string])`; DOM contract `[data-carousel]` root, `[data-carousel-track]`, `[data-carousel-prev]`, `[data-carousel-next]`.

- [ ] **Step 1: Write `tests/carousel-test.php`** — 3 card-arg items: root has `aria-roledescription="carousel"` and `data-carousel`; 3 slides each `role="group" aria-roledescription="slide"` with `aria-label="1 of 3"` … `"3 of 3"`; contains `data-carousel-prev` and `data-carousel-next` buttons with accessible labels; `per_view => 3` adds `lg:basis-1/3` to slides; a `ComponentView` item (`component_html('<p>x</p>')`) is rendered as-is; 1 item → no `data-carousel-prev`; 0 items → empty output; unknown `per_view` → `basis-full` only.

- [ ] **Step 2: Run** `TP_TEST carousel` — Expected: FAIL.

- [ ] **Step 3: Implement template/config** — track `flex snap-x snap-mandatory overflow-x-auto gap-4 scroll-smooth` (`tabindex="0"`), slide `shrink-0 snap-start basis-full` + `md:basis-1/2` (per_view ≥ 2) + `lg:basis-1/3` (per_view 3). Controls: outline icon buttons `size-8 rounded-full` with inline chevron SVGs and `aria-label` "Previous slide"/"Next slide" (translatable). Array items → `component('card', $item)`; ComponentView → echo.

- [ ] **Step 4: Implement script in `main.js`** — for each `[data-carousel]`: prev/next scroll the track by one slide width (`track.scrollBy({ left: ±slide.offsetWidth + gap })`); on `scroll` (rAF-throttled) set `disabled` on prev at start / next at end; `keydown` ArrowLeft/ArrowRight on the track triggers prev/next; respect `prefers-reduced-motion` by using `behavior: 'auto'`.

- [ ] **Step 5: Run** `npm run build && TP_TEST carousel` — Expected: PASS. Manually: buttons, keys, swipe; with JS disabled the track still scrolls and buttons are hidden.

- [ ] **Step 6: Commit** — `feat: carousel component`

---

### Task 7: ACF blocks (accordion, text-media, carousel, hero, card)

**Files:**
- Create per slug in `accordion text-media carousel hero card`: `blocks/<slug>/block.json`, `blocks/<slug>/<slug>.php`
- Create: `includes/acf-json/group_tp_<slug>.json` ×5 (key `group_tp_<slug>`, location `block == acf/<slug>`)
- Create: `tests/blocks-test.php`

**Interfaces:**
- Consumes: components from Tasks 2–6.
- Produces: blocks `acf/accordion`, `acf/text-media`, `acf/carousel`, `acf/hero`, `acf/card` (category `design`, `"acf": {"mode": "preview"}`, `supports.align: ["wide","full"]`, `anchor: true`). Field names (renderers read these):

| Block | Fields → component args |
|---|---|
| accordion | `items` repeater (`title` text, `content` wysiwyg) → `items`; `type` select single/multiple |
| text-media | `kicker`, `title`, `content` wysiwyg, `image` (return ID), `media_position` select, `links` repeater (`link` link, `variant` select default/secondary/outline) → `actions` as `['acf_link' => …, 'variant' => …]` |
| carousel | `slides` repeater (`image` ID, `title`, `description` textarea, `link` link) → `items` as card args (`image_id`, `title`, `description`, `acf_link`); `per_view` select 1/2/3 |
| hero | `kicker`, `title`, `description` wysiwyg, `image` ID, `background_image` ID, `align` select left/center, `links` repeater as text-media |
| card | `image` ID, `title`, `description` textarea, `link` link → card `button` `['acf_link' => link, 'variant' => 'outline']` |

- [ ] **Step 1: Write `tests/blocks-test.php`** — for each slug: `WP_Block_Type_Registry::get_instance()->is_registered("acf/{$slug}")`; `acf_get_field_group("group_tp_{$slug}")` exists and its location targets `acf/{$slug}`; the renderer file exists. Then render each block with sample data via `acf_render_block(['name' => "acf/{$slug}", 'id' => "test-{$slug}", 'data' => [...field_name => value...], 'mode' => 'preview'], '', false, 0)` captured with output buffering, and assert it contains `component-<slug>` (for text-media/accordion/carousel/hero/card respectively). Empty data must render the `templates/block-preview.php` placeholder in admin preview and nothing on the front end.

- [ ] **Step 2: Run** `TP_TEST blocks` — Expected: FAIL.

- [ ] **Step 3: Implement block.json + renderers** — renderer pattern as `blocks/example/example.php`: read fields with `get_field`, build args, `echo component(...)`; when required content is empty and `$is_preview`, include `templates/block-preview.php` with block title/description. Pass block `anchor`/`className` through to component `id`/`class`.

- [ ] **Step 4: Write the five field-group JSON files** (ACF local JSON format matching `includes/acf-json/group_698e61abe058e.json`).

- [ ] **Step 5: Run** `TP_TEST blocks` — Expected: PASS. In the editor: insert each block, fill fields, preview renders; front end renders.

- [ ] **Step 6: Commit** — `feat: ACF blocks for accordion, text-media, carousel, hero, card`

---

### Task 8: Components registry + code generator

**Files:**
- Create: `includes/core/components-docs.php`, `tests/registry-test.php`

**Interfaces:**
- Produces:
  - `tailpress_components_registry(): array<string, array>` — keyed by slug (folder name), sorted by `title`; each value is the docs array (`title, description, block|null, args[], examples[]`) plus `'slug'`. Reads `partials/components/*/*-docs.php` where the file basename is `<slug>-docs.php`. Memoised in a static.
  - `tailpress_components_example_image_id(): int` — newest image attachment ID or 0.
  - `tailpress_components_resolve_example(array $args): array` — recursively replaces the exact string `'{{example_image}}'` with `tailpress_components_example_image_id()`.
  - `tailpress_components_export(array $args, int $depth = 1): string` — PHP short-array source, 4-space indent per depth, list arrays without keys, strings single-quoted with `\` and `'` escaped, ints/floats/bools/null literal, `'{{example_image}}'` emitted raw as `get_post_thumbnail_id()`.
  - `tailpress_components_code(string $slug, array $args): string` — `"<?php echo component('{$slug}', " . export . "); ?>"`.

- [ ] **Step 1: Write `tests/registry-test.php`**

```php
$code = tailpress_components_code('button', ['label' => "It's \\ </script>", 'size' => 'sm', 'disabled' => true, 'n' => 2, 'x' => null, 'list' => ['a', 'b'], 'image' => '{{example_image}}']);
tp_assert(str_starts_with($code, "<?php echo component('button', ["), 'code prefix');
tp_assert_contains("'label' => 'It\\'s \\\\ </script>'", $code, 'quotes and backslashes escaped');
tp_assert_contains("'disabled' => true", $code, 'bool literal');
tp_assert_contains("'x' => null", $code, 'null literal');
tp_assert_contains("'list' => [\n", $code, 'nested short array');
tp_assert_not_contains("0 =>", $code, 'list arrays have no keys');
tp_assert_contains("'image' => get_post_thumbnail_id()", $code, 'image placeholder printed as call');
$php = substr($code, 5, -3);
tp_assert(@eval('return function () { ' . str_replace('echo component', 'return', $php) . ' };') instanceof Closure, 'generated code parses');
$resolved = tailpress_components_resolve_example(['a' => ['b' => '{{example_image}}']]);
tp_assert(is_int($resolved['a']['b']), 'placeholder resolved to int');
$registry = tailpress_components_registry();
tp_assert(array_keys($registry) === array_values(array_map(fn($e) => $e['slug'], $registry)), 'keyed by slug');
tp_assert(!isset($registry['html']), 'undocumented components excluded');
```

- [ ] **Step 2: Run** `TP_TEST registry` — Expected: FAIL (functions undefined → fatal is acceptable as the failing signal).

- [ ] **Step 3: Implement** the five functions in `includes/core/components-docs.php` (auto-loaded by `functions.php` boot sequence).

- [ ] **Step 4: Run** `TP_TEST registry` — Expected: PASS.

- [ ] **Step 5: Commit** — `feat: components docs registry and code export`

---

### Task 9: Docs files for the six components

**Files:**
- Create: `partials/components/{accordion,button,card,carousel,hero,text-media}/<slug>-docs.php`
- Create: `tests/docs-test.php`

**Interfaces:**
- Consumes: docs contract from the spec §5; registry (Task 8).
- Produces: six registry entries. `block` values: accordion → `acf/accordion`, text-media → `acf/text-media`, carousel → `acf/carousel`, hero → `acf/hero`, card → `acf/card`, button → `null`. Descriptions are short client-readable sentences.

- [ ] **Step 1: Write `tests/docs-test.php`** — registry has exactly these six slugs; for each entry: non-empty `title`/`description`, every `args` row has `name,type,default,description`, 1–3 `examples` each with `title` and plain-data `args` (recursive check: only scalars, null, arrays); every `args` row name is an arg the component's config actually reads (grep the config/template file for `'<name>'`); rendering every resolved example yields non-empty HTML; `block` (when set) is a registered block type.

- [ ] **Step 2: Run** `TP_TEST docs` — Expected: FAIL.

- [ ] **Step 3: Write the six docs files.** Examples to include: button — all variants (one example rendering is one component call, so: "Default", "Outline", "Link"); card — image + button; hero — centered with two actions, and with image; accordion — single (3 items) and multiple; text-media — image right, image left; carousel — 5 card slides `per_view => 3`. Image args use `'{{example_image}}'`.

- [ ] **Step 4: Run** `TP_TEST docs` — Expected: PASS.

- [ ] **Step 5: Commit** — `docs: component docs entries`

---

### Task 10: Components page template

**Files:**
- Create: `templates/template-components.php`, `partials/components-page/overview.php`, `partials/components-page/detail.php`, `tests/page-test.php`
- Modify: `assets/scripts/main.js` (tabs + copy), `docs/components.md` (shorten)

**Interfaces:**
- Consumes: Task 8 functions, Task 9 entries.
- Produces: page template "Components" (`Template Name: Components`). URL contract: page permalink → overview; `?component=<slug>` → detail. DOM contract for JS: `[data-tabs]` with `[role=tab][aria-controls]` and `[role=tabpanel]`; `[data-copy]` button whose `data-copy-target` is the id of the `<pre>`.

- [ ] **Step 1: Write `tests/page-test.php`** — helper renders the template for a given `$_GET['component']` by `ob_start(); include get_template_directory() . '/partials/components-page/<overview|detail>.php'` via a `tailpress_components_page_view(?string $slug): string` function (defined in `includes/core/components-docs.php`, returns the rendered body without header/footer). Assert: `null` → overview contains all six titles and links `?component=<slug>`; `'accordion'` → contains title, "Block available"-badge, `role="tablist"`, a `<pre` whose text equals `esc_html(tailpress_components_code('accordion', <first example args>))`, an args `<table`; `'nope'` and `'"><script>alert(1)</script>'` → overview, and output does not contain `<script>alert`; sidebar lists all six with `aria-current="page"` on the active one.

- [ ] **Step 2: Run** `TP_TEST page` — Expected: FAIL.

- [ ] **Step 3: Implement** `tailpress_components_page_view()` (sanitize with `sanitize_key`, unknown → overview), `overview.php` (grid of `card`-styled links: title, description, block badge), `detail.php` (sidebar `nav` sticky on `lg`, list on mobile above content; heading + description + block badge; per example: title, Preview/Code tabs — preview panel `rounded-xl border p-10 flex items-center justify-center`, code panel `<pre id=…><code>` with `bg-muted text-sm` + copy button; args table `text-sm` with `border-b` rows). Template file: `get_header()`, `<main class="mx-auto max-w-6xl px-6 py-12">`, `echo tailpress_components_page_view(isset($_GET['component']) ? wp_unslash($_GET['component']) : null)`, `get_footer()`.

- [ ] **Step 4: Implement tabs + copy in `main.js`** — tabs: click/ArrowLeft/ArrowRight switch `aria-selected`, `tabindex`, `hidden` on panels; without JS both panels visible (panels get `hidden` only when JS initialises). Copy: `navigator.clipboard.writeText(pre.textContent)`, label swaps to "Copied" for 2s.

- [ ] **Step 5: Shorten `docs/components.md`** — keep API + safety rules; replace per-component sections with the docs-file contract (spec §5 code block) and "See the Components page (Template: Components) for the catalogue".

- [ ] **Step 6: Run** `npm run build && TP_TEST` — Expected: all tests pass. Manually: create page "Components" with the template; check overview, each detail page, light/dark, tabs by keyboard, copy, JS disabled.

- [ ] **Step 7: Commit** — `feat: components showcase page`

---

### Task 11: Final verification

- [ ] **Step 1:** `npm run build` — Expected: no errors.
- [ ] **Step 2:** `for f in $(git diff --name-only main -- '*.php'); do "$PHP" -l "$f"; done` (with `$PHP` = Local php path above) — Expected: "No syntax errors" for each.
- [ ] **Step 3:** `TP_TEST` — Expected: `0 failed`.
- [ ] **Step 4:** `grep -rEn '\b(slate|gray|zinc)-[0-9]{2,3}\b|!text-' --include='*.php' . --exclude-dir=node_modules` — Expected: no output.
- [ ] **Step 5:** With `WP_DEBUG` true in `wp-config.php` temporarily, load the Components page and a page using all five blocks — Expected: no notices; restore `WP_DEBUG`.
- [ ] **Step 6:** `graphify update .` if available; commit any remaining changes.
