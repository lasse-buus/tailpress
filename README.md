# TailPress

The WordPress theme behind Puls sites, built with ACF blocks, Tailwind v4 and Gulp. All of its components are square, with no rounded corners.

## Requirements

- WordPress 6.4+ and PHP 8.1+
- ACF PRO (blocks and the theme options pages)
- Node.js LTS for building assets

## Development

```sh
npm install
npm run dev     # build, then watch assets
npm run build   # production build into dist/
npm test        # runs tests/*-test.php through WP-CLI (needs a running site)
npm test -- updater   # a single test file
```

`assets/scripts/main.js` is bundled with esbuild, so it can import npm packages (the carousel uses [Splide](https://splidejs.com)).

`dist/` is build output and is not committed. Releases include it.

## Structure

| Path | What lives there |
| --- | --- |
| `assets/styles/main.css` | Tailwind entry and design tokens (`--primary`, `--radius`, …) |
| `includes/core/` | Theme runtime: components, site frame, updater, file-editor lockdown |
| `includes/extend/` | Setup, assets, ACF, blocks, nav walker, post types |
| `partials/components/<name>/` | Component templates, config and docs |
| `blocks/<name>/` | ACF blocks that render components |
| `includes/acf-json/` | ACF field groups (synced JSON) |
| `tests/` | Test suite (`*-test.php`) |

See [docs/components.md](docs/components.md) for the component API. To browse every component with previews and code, create a page and give it the **Components** template.

## Releasing and updating sites

Sites get the theme from GitHub releases and update from **Dashboard → Updates**, like any other theme. You can also turn on auto-updates per site.

1. Bump `Version:` in `style.css` and `version` in `package.json` (and run `npm install` to sync the lockfile).
2. Commit, then tag and push: `git tag v1.2.0 && git push origin main v1.2.0`.
3. The release workflow checks that the tag matches `style.css` and builds `tailpress.zip`, then publishes the release.

WordPress checks for new releases twice a day, and at most hourly when you open the Themes page. To see a new release right away, click **Check again** under **Dashboard → Updates**. The Themes page has no such button. Sites on 1.1.0 or older don't have the updater yet: install the latest release on each of them once.

Code only changes through this repo. The theme turns off the theme and plugin file editors in wp-admin, and each update replaces the whole theme folder.
