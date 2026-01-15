# Sat News V2 Theme

A custom Genesis child theme for WordPress.

**Theme URI:** https://denis.swishfolio.com/
**Author:** Denis
**Author URI:** https://denis.swishfolio.com/

## Description

Sat News V2 is a child theme created for the Genesis Framework. This theme provides a modern, responsive design optimized for news and content-focused websites.

## Requirements

- WordPress 5.4 or higher
- PHP 5.6 or higher
- Genesis Framework (parent theme)

## Installation Instructions

1. Upload the Genesis parent theme to your wp-content/themes/ directory.
2. Upload the Sat News V2 theme folder to your wp-content/themes/ directory.
3. Go to your WordPress dashboard and select Appearance > Themes.
4. Activate the Sat News V2 theme.
5. Inside your WordPress dashboard, go to Genesis > Theme Settings and configure them to your liking.

## Features

- Built on the Genesis Framework
- Mobile responsive design
- Accessibility ready
- Block editor (Gutenberg) support
- Custom color options
- WooCommerce support
- Translation ready
- Footer widgets
- Multiple layout options

## Theme Support

For theme support and documentation, please visit https://denis.swishfolio.com/

## Customization

### Customizer Options

Navigate to Appearance > Customize to access:
- Logo width settings
- Link color customization
- Accent color customization

### Widget Areas

This theme includes:
- Primary Sidebar
- Three Footer Widget Areas
- After Entry Widget Area

## For Developers

This theme includes development tooling to maintain code quality and WordPress coding standards.

### PHP Development Tools

**Requirements:**
- [Composer](https://getcomposer.org/doc/00-intro.md#downloading-the-composer-executable) installed globally

**Setup:**
1. In the command line, change directory to the sat-news-v2 folder.
2. Run `composer install` to install PHP development dependencies.

**Available Commands:**
- `composer phpcs` - Run coding standards checks
- `composer phpcbf` - Automatically fix coding standards violations

### npm Scripts

**Requirements:**
- [Node.js](https://nodejs.org/) and npm installed

**Setup:**
1. In the command line, change directory to the sat-news-v2 folder.
2. Run `npm install` to install dependencies.

**Available Scripts:**
- `npm run autoprefixer` - Add and remove vendor prefixes in CSS files
- `npm run makepot` - Regenerate the `languages/sat-news-v2.pot` translation file
- `npm run lint:css` - Check CSS files for style violations
- `npm run lint:js` - Check JavaScript files for style violations
- `npm run fix:js` - Automatically fix JavaScript style violations
- `npm run zip` - Create a distribution-ready zip file

### Packaging for Distribution

1. Complete the npm setup steps above.
2. Bump version numbers in `style.css` and `package.json`.
3. Commit your changes.
4. Run `npm run zip` to create a distribution-ready `sat-news-v2.zip` file.

## File Structure

```
sat-news-v2/
├── config/              # Theme configuration files
├── lib/                 # Theme functionality
│   ├── gutenberg/       # Block editor support
│   └── woocommerce/     # WooCommerce integration
├── languages/           # Translation files
├── page-templates/      # Custom page templates
└── style.css            # Main stylesheet
```

## Changelog

See [CHANGELOG.md](CHANGELOG.md) for version history.

## License

This theme is licensed under GPL-2.0-or-later.
License URI: https://www.gnu.org/licenses/gpl-2.0.html

## Credits

Built with the Genesis Framework by StudioPress.
