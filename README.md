# Elastic Google Skin for Roundcube

This skin is a Google Material Design-inspired variant of the default Elastic skin for Roundcube 1.7.x. It preserves all functionality while applying a modern visual design based on Google's Material Design 3 guidelines.

## Installation

1. Copy the entire `elastic-google` directory to your Roundcube skins directory:
   ```bash
   cp -r elastic-google /path/to/roundcube/skins/
   ```

2. Ensure the directory structure is:
   ```
   skins/
   └── elastic-google/
       ├── meta.json
       ├── templates/
       ├── styles/
       ├── images/
       └── ...
   ```

3. Clear Roundcube's cache (optional but recommended):
   ```bash
   php bin/rcmail.php --clear-cache
   ```

4. Log into Roundcube and navigate to Settings → Display -> Skin.
5. Select "Elastic Google" from the list of available skins.

6. (Optional) To make it the default skin, move it to the top of the skin list or configure your preferences accordingly.

## Features

- Material 3 design inspired by Gmail
- Updated color palette with Google brand colors
- Modern typography using Roboto
- Enhanced sidebar with increased width and improved styling
- Gmail-like toolbar with icon-only buttons
- Improved message list with hover and selection states
- Contemporary reading pane with avatar support
- Responsive design for desktop, tablet, and mobile
- Full dark mode support using `prefers-color-scheme`
- Accessibility-focused color contrast and focus indicators
- Subtle animations for improved user feedback

## Development

To customize the skin:
- Edit `styles/elastic-google.css` for color and layout modifications
- Modify templates in the `templates/` directory for structural changes
- Add custom icons to the `images/` directory as needed
- Test changes by clearing cache and refreshing the skin selection page

## Compatibility

- Roundcube 1.7.x
- PHP 8.2+
- All major browsers (Chrome, Firefox, Safari, Edge)
- Works in both light and dark mode

## License

GPL-3.0-or-later