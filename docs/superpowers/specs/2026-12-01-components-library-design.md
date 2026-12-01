# Components library & shadcn-style design system — design

Date: 2026-12-01
Status: draft for approval

## Intent

TailPress should be both a working site and the starter theme copied into new client
projects. To serve that, it needs:

1. **One source of design truth.** All styling comes from a single set of design tokens
   (shadcn-style CSS variables), not hardcoded Tailwind colours scattered across
   components and templates. Rebranding a new project = editing one block of CSS.
2. **A shadcn-style component set.** Three new components (accordion, text-media,
   carousel) and three restyled ones (button, hero, card), all with the shadcn look:
   neutral palette, 1px borders, small radius, subtle states, light + dark.
3. **A Components page** modelled on https://ui.shadcn.com/docs/components, showing what
   components and blocks are available. Audience is **both** developers (code + args)
   and clients ("here is what your site can do").

## Goals

- Design tokens defined once in `assets/styles/main.css`, consumed by Tailwind
  utilities, by every component, by the theme chrome (header, footer, menu, 404,
  block preview) and by the editor colour palette via `theme.json`.
- New components: `accordion`, `text-media`, `carousel` — each a PHP component plus an
  ACF block.
- Restyled components: `button`, `hero`, `card` — shadcn styling, existing arguments
  keep working. `hero` and `card` also get ACF blocks. `content` and the `example`
  block are moved onto tokens too (no redesign).
- A "Components" page template that auto-discovers documented components and renders a
  shadcn-style docs UI: sidebar, per-component view, Preview / Code toggle, arguments
  table, "available as block" marker.
- Everything works without JavaScript; JS only enhances.

## Non-goals

- No new npm/JS dependencies (no slider library, no React blocks, no Storybook).
- No carousel autoplay.
- No Customizer / admin UI for editing tokens — tokens are edited in CSS.
- No restyling of core Gutenberg blocks beyond what the `theme.json` palette gives.
- No automated test suite introduction.

## Anti-goals (failure even if it "works")

- The Components page showing something different from what the component really
  renders, or code samples that don't run.
- Any hardcoded colour left in components/templates after the token pass (`slate-*`,
  `#hex`, `!text-white` etc.), other than inside the token definitions.
- Breaking existing callers: `component('button', ['variant' => 'primary', 'size' => 'md'])`,
  current `card` and `hero` args, and the `example` block must still render.
- Accordion or carousel content becoming unreachable without JS or by keyboard.

## Constraints (from the codebase)

- Component runtime: `includes/core/components.php` — `component($name, $args)` loads
  `partials/components/<name>/<name>-config.php` then `<name>.php`. Config uses
  `ComponentArgs` (`add_option_default`, `mark_as_option`, `add_default_class`, `set`).
  Non-option args become HTML attributes.
- Blocks: `includes/extend/blocks.php` auto-registers every `blocks/<slug>/block.json`
  as an ACF block rendering `blocks/<slug>/<slug>.php`; per-block `<slug>.scss` / `.js`
  are built by gulp to `dist/` and enqueued on render.
- ACF Pro is in use (options page exists) → repeater fields are available. Field groups
  live as local JSON in `includes/acf-json/`.
- Tailwind v4 via `@import "tailwindcss"` with `@custom-variant dark (&:where(.dark, .dark *))`;
  dark mode is toggled by a `.dark` class from `assets/scripts/main.js`.
- `dist/styles/main.min.css` is already loaded into the editor iframe, so tokens defined
  there apply in the editor too.
- Build: `npm run build` (gulp). No PHP test suite; WP-CLI is not on PATH.

## Approaches considered (for the Components page)

| | Approach | Trade-off |
|---|---|---|
| **A (chosen)** | Page template that discovers a `<name>-docs.php` per component; preview and code are both generated from the same example args | One small docs file per component; page can never drift; carries into every new project for free |
| B | Hand-built WordPress page with blocks + manual code snippets | No code, but goes stale, can only show blocks, fails the starter-theme goal |
| C | Separate `/components/` route outside WP pages (Storybook-like) | Clean dev tool, but clients can't find it, adds routing, gains nothing over A |

The user picked **A**.

## Design

### 1. Design tokens (one place)

In `assets/styles/main.css`, add shadcn's token set as CSS variables on `:root` and
`.dark`:

`--background --foreground --card --card-foreground --popover --popover-foreground
--primary --primary-foreground --secondary --secondary-foreground --muted
--muted-foreground --accent --accent-foreground --destructive --border --input --ring
--radius`

Values: shadcn's default *neutral* theme (oklch), light and dark — **except `--primary`,
which is the brand colour** (user's decision). There is no separate brand token: to
rebrand a project you change `--primary` / `--primary-foreground` (and `--ring`, which
follows primary). Initial brand = the current blue accent `#2563eb` (as oklch) with
white `--primary-foreground`; dark mode uses a slightly lighter blue of the same hue so
it holds contrast on the dark background.

Map them into Tailwind with `@theme inline` (`--color-primary: var(--primary)`, …,
`--radius-sm/md/lg/xl` derived from `--radius`) so utilities like `bg-primary`,
`text-muted-foreground`, `border-border`, `ring-ring`, `rounded-lg` exist. Set base
styles: `body { bg-background text-foreground }`, default border colour = `border`.

Replace `--tp-radius` and all hardcoded colours in `main.css` (menu, toggles, focus
outlines, etc.) with token references.

`theme.json` palette entries point at the tokens (`"color": "var(--primary)"`), so the
editor palette is the same source. Keep existing slugs (saved content in the local DB
uses `has-primary-background-color`, `has-primary-color`, `has-surface-color`) and map
them **by role, not by name** (builder's call, from the review):

| Slug | Today | Maps to | Why |
|---|---|---|---|
| `primary` | #0f172a | `var(--primary)` | same role — note: existing primary-coloured content turns from near-black to brand blue (accepted consequence of primary = brand) |
| `accent` | #2563eb brand blue | `var(--primary)` | primary *is* the brand colour now; shadcn `--accent` is a near-white hover bg, name-mapping would wash out content |
| `muted` | #64748b grey text | `var(--muted-foreground)` | same role |
| `surface` | #f8fafc light | `var(--primary-foreground)` | it's used as text on primary; flips with primary in dark mode |

Add `background`, `foreground`, `border`, `destructive` as new slugs.

Token sweep also covers: `header.php`, `footer.php`, `404.php`, `index.php`/`partials/*`,
`templates/block-preview.php`, `blocks/example/*`, and all component configs/templates.

### 2. Component styling convention

Mirror shadcn's "variants" pattern in PHP: each config holds a small variant→classes map
and adds classes via `add_default_class`, always using token utilities. Keep the
existing `component-<name>` / `component-<name>__part` hook classes for targeting.

### 3. Components

All new/restyled components follow the existing config + template pattern, escape per
`docs/components.md` safety rules, and accept `class` like today.

**button** (restyle)
- `variant`: `default`, `secondary`, `outline`, `ghost`, `destructive`, `link`.
  `primary` stays as an alias of `default` (existing callers).
- `size`: `sm`, `md` (default), `lg`, `icon`.
- Classes per shadcn button (inline-flex, gap-2, rounded-md, text-sm font-medium,
  focus-visible ring, disabled opacity). Remove the current hardcoded class string and
  the `!important` overrides.

**card** (restyle)
- Keep all current args. Markup follows shadcn structure:
  `rounded-xl border bg-card text-card-foreground shadow-sm`, with header (title,
  description), content (children slots), footer (button/actions). Image sits on top,
  edge-to-edge.

**hero** (restyle)
- Keep all current args (`kicker`, `title`, `title_level`, `description`,
  `background_image_id`, `image_id`/`image`, `actions`, `align`). Kicker becomes a
  small badge-style pill; title uses shadcn's tight heading scale; muted description;
  actions as buttons. `align`: `left` | `center`. When `image_id` is set, two-column on
  `lg`.

**accordion** (new)
- Args: `items` (array of `['title' => string, 'content' => rich html]`),
  `type` (`single` | `multiple`, default `single`), `open` (int index or null),
  `title_level` (for summary heading semantics, default 3).
- Markup: `<details>/<summary>` per item. `single` uses the native `name` attribute on
  `<details>` for exclusive behaviour → **no JS**. Content via `wp_kses_post`.
- Style: shadcn accordion — bottom border per item, chevron rotating on open, hover
  underline on trigger. Open/close animation as CSS progressive enhancement
  (`::details-content` / `interpolate-size`); no animation where unsupported.

**text-media** (new)
- Args: `kicker`, `title`, `title_level` (default 2), `content` (rich html), `image`
  (int|ACF array, normalised via existing `component_image_id`), `image_size`,
  `media_position` (`left` | `right`, default `right`), `actions` (button args array).
- Two columns on `md+`, stacked on mobile (text first). Image `rounded-xl border`.

**carousel** (new)
- Args: `items` (array of ComponentView or card-args arrays), `per_view`
  (`1` | `2` | `3`, default 1; responsive — 1 on mobile), `label` (accessible name).
- Markup: region with `aria-roledescription="carousel"`, a horizontal scroll-snap track,
  each slide `role="group" aria-roledescription="slide" aria-label="n of N"`,
  previous/next outline-icon buttons.
- No-JS: track is natively scrollable/swipeable; buttons hidden until JS loads
  (via existing `html.js` class).
- JS (in `assets/scripts/main.js`, initialised on `[data-carousel]`): prev/next scroll by
  one slide width, disable buttons at ends, arrow-key support on the focused track.
  Lives in global JS because the component is usable outside blocks.

### 4. Blocks

New ACF blocks in `blocks/<slug>/` with `block.json`, `<slug>.php` renderer and an ACF
field group JSON in `includes/acf-json/`. Renderers only map fields → component args.

| Block | Fields |
|---|---|
| `acf/accordion` | repeater `items` (title text, content wysiwyg), `type` select |
| `acf/text-media` | kicker, title, content (wysiwyg), image, media_position select, repeater of links (ACF link → button `acf_link`, variant select) |
| `acf/carousel` | repeater `slides` (image, title, description, link) → rendered as `card` items; `per_view` select |
| `acf/hero` | kicker, title, description, image, background image, align, links repeater |
| `acf/card` | image, title, description, link |

The existing `example` block stays and is moved onto tokens. The empty
`blocks/text-media/` folder is filled by this work.

### 5. Components page

**Registry.** Each documented component gets `partials/components/<name>/<name>-docs.php`
returning:

```php
return [
    'title'       => 'Accordion',
    'description' => 'A vertically stacked set of collapsible sections.',
    'block'       => 'acf/accordion',          // or null if component-only
    'args'        => [                           // arguments table
        ['name' => 'items', 'type' => 'array', 'default' => '[]', 'description' => '…'],
    ],
    'examples'    => [                           // 1–8; first one is the hero preview
        ['title' => 'Default', 'args' => [ /* plain component() args */ ]],
    ],
];
```

Rule: example `args` are plain data (arrays/scalars, nested button args as arrays) so
the code view can be generated from them. A helper renders the code view as
`<?php echo component('<name>', [ … ]); ?>` using short-array syntax.

A helper `tailpress_components_registry()` globs `partials/components/*/*-docs.php`
and returns entries sorted by title. Components without a docs file (`html`) are not
listed.

**Template.** `templates/template-components.php` with `Template Name: Components`.
User creates a page (e.g. "Components"), assigns the template; it can be
password-protected or left out of menus as wanted.

**Layout** (shadcn docs):

```
┌───────────────┬──────────────────────────────────────────┐
│ Components    │ Accordion                                 │
│  Accordion    │ A vertically stacked set of collapsible…  │
│  Button       │ [Block available]                          │
│  Card         │ ┌ Preview | Code ───────────────────────┐ │
│  Carousel     │ │   (live render)            [Copy]     │ │
│  Hero         │ └───────────────────────────────────────┘ │
│  Text media   │ Examples …                                 │
│               │ Arguments                                  │
│               │  name | type | default | description       │
└───────────────┴──────────────────────────────────────────┘
```

- No `?component=` query arg → overview grid of all components (card per component
  with title, description, block marker) — the client-friendly landing.
- `?component=<slug>` → that component's page. Unknown slug → overview.
- Sticky sidebar on `lg`, collapses to a select/list on mobile.
- Preview/Code tabs: accessible tabs (ARIA tablist) in `main.js`; without JS both
  panels show stacked. Copy button uses `navigator.clipboard`.
- Previews follow the site's light/dark toggle.

**Example images.** Example args may use the placeholder string `'{{example_image}}'`
or `'{{example_image:N}}'` (N = 1-based integer, 1 = newest) for any image arg (builder's
call, from the review). The page resolves it to the Nth newest image attachment ID for
the preview (wrapping around if the library has fewer than N images; 0 if it is empty →
component renders without image), so examples can show different photos.
`'{{example_image}}'` equals `:1`. The image list is queried once per request. The code
view prints any such placeholder as `get_post_thumbnail_id()` so the snippet runs on any
site. Only an exact value is a placeholder: text that merely contains it, or a malformed
N (`:0`, `:x`, `:-1`), stays a plain string. No other placeholders.

**Docs file.** `docs/components.md` is shortened to: the runtime API, safety rules, the
docs-file contract above, and a pointer to the Components page as the catalogue.

## Verification

- `npm run build` succeeds.
- `php -l` passes for every changed/new PHP file.
- In the local site: Components page overview and each component page render with no
  PHP notices (`WP_DEBUG` on), in light and dark; each new block inserts and renders in
  the editor and front end.
- Keyboard: accordion toggles with Enter/Space; carousel buttons and arrow keys work;
  focus rings visible.
- No-JS: accordion works, carousel scrolls, tabs show both panels.
- `grep` for `slate-|#[0-9a-f]{3,6}|!text-` in templates/components returns nothing
  outside token definitions.
- `graphify update .` after code changes.

## Left to the builder

- Exact oklch values (use shadcn neutral defaults).
- Exact Tailwind class strings per variant, within the shadcn look.
- Chevron/arrow icons (inline SVG).
- Field keys/names in the ACF JSON.
- Ordering of work (tokens first is recommended, since everything else depends on them).
