# Header & footer redesign — design (short)

Date: 2026-12-01 · Branch: feat/components-library · Builds on: 2026-12-01-components-library-design.md

## Intent
A modern, shadcn-style site frame for every TailPress project, using the design tokens and button component already on this branch.

## Goals
- **Header:** sticky; `bg-background/80` + backdrop blur, bottom border. Logo on the left, followed by the primary nav (inline on `lg`). On the right: the dark-mode toggle (now also on mobile) and an optional CTA button.
- **Mobile:** a menu button opens a slide-in panel from the right (sheet), with a dimmed backdrop. It contains the nav, with sub-menus as expandable rows, and the CTA at the bottom.
- **Dropdowns:** shadcn popover look (`bg-popover`, border, `rounded-md`, `shadow-md`). Keyboard, hover/focus-within and no-JS behaviour stay as they are today.
- **Footer:**
  - Top: a grid. The brand column holds the logo (or site name), the site tagline (Settings → General), address/email/phone from Theme settings, and social icons. Next to it, one column per top-level item of the **Footer** menu: that item is the column heading and its sub-items are the links.
  - Bottom bar: copyright line, separated by a border.
- **Logo:** the existing Theme settings `logo` field is used in the header and the footer. It falls back to the site name.
- **New Theme settings field:** `header_cta` (ACF link). Empty → no button. Rendered with `component('button', ['acf_link' => …, 'size' => 'sm'])`.

## Non-goals
- Mega menus, a search field, or a second footer menu location.
- No new JS dependencies, and no rewrite of the menu JS beyond what the panel needs.
- No dark-mode toggle in the footer: one toggle in the header, because the JS binds a single toggle.

## Constraints
- All colours come from tokens. Nothing is hardcoded.
- Existing menu locations stay: `primary` (depth 3) and `footer`. The footer depth changes from 1 to 2.
- `TailPress_Nav_Walker` is kept and extended only if the markup requires it.
- Accessibility:
  - The mobile panel is a labelled dialog region with focus moved into it on open and returned on close.
  - Esc closes the panel, and the page doesn't scroll behind it.
  - Footer column headings are exposed as headings or labelled lists.
  - Social links keep their sr-only labels.
- Without JS: the nav and sub-menus stay reachable, as today.

## Approach
There's one sensible way: rework `header.php`, `footer.php` and the menu/footer rules in `main.css` in place, reusing the existing menu JS and the button component.
- A separate header/footer "component" was ruled out because there is exactly one of each per site.
- A JS-rendered menu was ruled out because it breaks the no-JS behaviour.

## Verification
- Tests cover:
  - Header markup: logo vs. site-name fallback, CTA rendered only when set.
  - Footer: columns from a test menu with children, and contact/social output only when set.
  - No hardcoded colours.
- `npm run build`, full suite and `php -l` all pass.
- Manual browser pass: desktop dropdowns, mobile panel (open/close/Esc/focus), dark mode, no-JS.

## Left to the builder
Exact spacing and class strings within the shadcn look, the icons (inline SVG), and the footer column count breakpoints.
