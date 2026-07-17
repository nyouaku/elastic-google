# Templates

No templates are overridden in this skin.

Elastic Google is implemented as a pure CSS child skin: every visual
change (sidebar, toolbar, message list, reading pane, compose window,
login screen, forms, buttons, dark mode, responsive behavior) is done
through `styles.css` alone, layered on top of the inherited `elastic`
templates via the `"extends": "elastic"` key in `meta.json`.

This folder is kept empty on purpose so that:

- All `<roundcube:*/>` tags and the placeholder engine stay exactly as
  Roundcube core / the Elastic skin ships them.
- The skin stays compatible with future Roundcube/Elastic updates,
  since there is no template markup to fall out of sync.

If a future requirement genuinely needs different markup (not just
different styling), copy the specific file from
`skins/elastic/templates/` into this folder, edit only what's needed,
and keep every `roundcube:*` tag intact.
