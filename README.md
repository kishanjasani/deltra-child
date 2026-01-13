# Deltra Child Theme

A child theme for the Deltra WordPress theme.

## Description

This is a child theme of Deltra, allowing you to customize the parent theme without modifying its core files. All customizations made in this child theme will be preserved when the parent theme is updated.

## Requirements

- WordPress 6.7 or higher
- PHP 7.4 or higher
- Deltra parent theme installed and activated

## Installation

1. Upload the `deltra-child` folder to `/wp-content/themes/`
2. Make sure the parent theme (Deltra) is installed
3. Go to Appearance > Themes in WordPress admin
4. Activate the Deltra Child theme

## File Structure

```
deltra-child/
├── style.css           # Child theme stylesheet
├── functions.php       # Theme functions and enqueues
├── theme.json         # Theme configuration
└── README.md          # This file
```

## Customization

### Adding Custom Styles

Add your custom CSS to `style.css` after the theme header.

### Adding Custom Functions

Add custom PHP functions to `functions.php`.

### Overriding Theme.json Settings

Modify `theme.json` to override parent theme settings like colors, typography, spacing, etc.

### Template Overrides

To override parent theme templates:
1. Copy the template file from the parent theme
2. Paste it in the child theme maintaining the same directory structure
3. Modify as needed

## Support

For support with the parent theme, visit: https://github.com/kishanjasani/deltra

## License

GNU General Public License v3.0 or later
