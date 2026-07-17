# Images

Empty on purpose. Because `meta.json` sets `"extends": "elastic"`,
Roundcube automatically falls back to `skins/elastic/images/` for every
icon, sprite, and asset that isn't overridden here.

Drop files in this folder only when you want to replace a specific
asset, e.g.:

- `logo.svg` — replaces the top-left brand logo
- `favicon.ico` — replaces the browser tab icon

Roundcube resolves `images/<file>` by checking this skin first, then
falling back to Elastic's own `images/` folder.
