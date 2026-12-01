# TailPress Component Library

## Purpose
The component runtime provides reusable PHP-rendered UI primitives for custom blocks and templates.

## API

### `component(string $name, array $args = []): ComponentView`
Creates a component view object that can be echoed or rendered.

### `component_print(string $name, array $args = []): void`
Creates and prints a component directly.

### `component_html(string $html): ComponentView`
Wraps trusted/sanitized HTML content as a component view.

## Safety Rules
- Text: escaped with `esc_html()`.
- URLs: escaped with `esc_url()`.
- Attributes: escaped and validated in runtime.
- Rich content: sanitized with `wp_kses_post()`.

## Docs file contract
Each documented component has `partials/components/<name>/<name>-docs.php` returning:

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

Example `args` are plain data (arrays/scalars) so the code view can be generated from them.
Use `'{{example_image}}'` or `'{{example_image:N}}'` for an image arg (N = 1, 2, 3 …,
1 = newest). The page resolves it to the Nth newest image attachment (wrapping around if
the library has fewer than N images, 0 if it is empty) so neighbouring examples can show
different photos; the code view prints `get_post_thumbnail_id()`. `'{{example_image}}'`
equals `:1`. Only an exact value counts: text that merely contains the placeholder, or a
malformed N (`:0`, `:x`, `:-1`), stays a plain string.

## Catalogue
See the Components page (Template: Components) for the catalogue of components, live
previews, copyable code and argument tables. Create a page, assign the "Components"
template; `?component=<slug>` shows one component.

## Creating New Components
1. Create folder: `partials/components/{name}`.
2. Add `{name}.php` template.
3. Add optional `{name}-config.php` for defaults/normalization.
4. Use `ComponentArgs` helpers (`add_option_default`, `mark_as_option`, `add_default_class`).
5. Keep escaping strict by default.
