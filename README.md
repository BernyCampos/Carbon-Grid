# Carbon Grid

A visual theme for **Pelican Panel** featuring a micro-grid background, solid surfaces, crisp borders, and independent light and dark color palettes.

**Version:** 0.5.5 · **Author:** BernyC · **License:** MIT  
**Declared manifest target:** Pelican Panel ^1.0.0 (includes 1.0.1) · Plugin API 1 · `app`, `admin`, and `server` panels.

![Server list with dark cards, status indicators, and a grid background](docs/images/servers.png)

## Contents

- [Features](#features)
- [Screenshots](#screenshots)
- [Installation](#installation)
- [Configuration](#configuration)
- [Identifiers and integration](#identifiers-and-integration)
- [Development and packaging](#development-and-packaging)
- [Troubleshooting](#troubleshooting)
- [License](#license)

## Features

- Integration with Pelican's native theme switcher through `HasTheme`.
- A 28 × 28 px background grid and top accent strip, with 1 px surface borders and subtle shadows.
- Styles for Filament navigation, cards, tables, forms, buttons, tabs, modals, and dropdown menus.
- Nine configurable colors per mode: background, surface, accent, secondary, text, muted text, danger, success, and warning.
- Four starting palettes and seven structure and appearance controls.
- Settings saved to the panel's `.env` file through `CARBON_GRID_*` variables.
- CSS scoped to the active theme using `@scope` and the `carbon-grid-active` marker.
- Visible focus styles, reduced-motion and reduced-transparency rules, and spacing adjustments below 700 px.

Carbon Grid changes the panel's appearance. The console, file manager, metrics, and server controls shown in the screenshots belong to Pelican or installed plugins. The theme does not implement those tools or add an administration backend.

## Screenshots

All four original screenshots are included in `docs/images/`, without relying on external image hosting. They show a customized dark-mode installation with pink and orange accents consistent with **Studio Crimson**; the code defaults to orange and blue. The “Bexx Studios” branding, servers, and other visible plugins belong to that installation.

### Servers

The cover image shows the server list, cards, status indicators, and resource usage.

### Console

![Server console with Start, Restart, and Stop controls, resource cards, and log output](docs/images/console.png)

### Files

![File manager with sidebar navigation, search, actions, and a folder table](docs/images/files.png)

### Theme settings

![Settings form with a palette selector, nine dark-mode colors, and the beginning of the light-mode section](docs/images/settings.png)

The screenshots document dark mode. The light palette is implemented in the code, but a light-mode screenshot is not included.

## Installation

1. Check that your Pelican installation supports the `HasTheme` API. This package's manifest declares `^1.0.0`; compatibility with other versions has not been certified here.
2. Use **`Carbon-Grid-0.5.5.zip`**, the installable package generated in `build/`. The `Carbon-Grid-0.5.5-source.zip` archive also includes tests and development tools.
3. Open **Plugins** in the administration panel and import the installable ZIP.
4. Enable **Carbon Grid** and select it using the panel's native theme switcher.
5. Open its settings, save your preferred appearance, and reload the page.

If you received the complete `carbon-grid.zip` archive, extract it first: the installable package is inside `carbon-grid/build/`. Do not upload the complete outer archive as a plugin.

The theme requires a browser that supports `@scope`, `:has()`, and `color-mix()`. Use a recent version and check the result in your users' browsers. The package contains PHP and CSS; it does not include a standalone application or its own npm build process.

## Configuration

### Starting palettes

The **Starting palette** selector offers:

| Option | Dark accent / secondary | Light accent / secondary |
| --- | --- | --- |
| Signal Amber | `#ff7a3d` / `#60a5fa` | `#d94e1f` / `#2563eb` |
| Blueprint Cobalt | `#38bdf8` / `#818cf8` | `#0369a1` / `#4338ca` |
| Phosphor Mint | `#34d399` / `#2dd4bf` | `#047857` / `#0f766e` |
| Studio Crimson | `#f43f5e` / `#fb923c` | `#be123c` / `#c2410c` |

Choosing a palette resets **all fields** to their defaults before applying the preset's variations. Phosphor Mint also sets grid intensity to `0.12`. **Custom** leaves the current values unchanged; it does not restore a previous configuration. The palette name is not saved as a separate setting: the resulting values are saved instead.

### Colors

Colors accept six-digit hexadecimal values: `#RRGGBB`.

| Form field | Dark key | Dark default | Light default |
| --- | --- | --- | --- |
| Canvas background | `bg` | `#0d0e11` | `#f4f3ef` |
| Panel surface | `surface` | `#16181d` | `#ffffff` |
| Primary signal | `accent` | `#ff7a3d` | `#d94e1f` |
| Secondary marker | `secondary` | `#60a5fa` | `#2563eb` |
| Primary ink | `text` | `#f1f3f5` | `#14161a` |
| Muted ink | `muted` | `#8f96a3` | `#575d69` |
| Danger | `danger` | `#fb7185` | `#c81e3a` |
| Success | `success` | `#34d399` | `#137a4b` |
| Warning | `warning` | `#fbbf24` | `#a15c07` |

Light-mode keys use the `light_` prefix, such as `light_bg`. The CSS applies these values when the `html` element does not have the `dark` class. Semantic colors registered through `getThemeColors()` are calculated from the dark-mode keys; the CSS adapts the components it covers to light mode. Third-party components may need their own adjustments.

### Grid & structure

| Control | Key | Default | Accepted range | Effect |
| --- | --- | --- | --- | --- |
| Surface density | `opacity` | `0.96` | `0.35–1` | Blends the surface color with the background |
| Overlay frost (px) | `blur` | `6` | `0–48` | Blurs the modal overlay |
| Corner chamfer (px) | `radius` | `6` | `4–32` | Base surface radius; some controls use a derived radius |
| Sidebar width (px) | `sidebar` | `248` | `200–320` | Sidebar width |
| Base text size (px) | `font` | `14` | `12–18` | Base font size; some components have their own sizes |
| Grid intensity | `glow` | `0.14` | `0–0.5` | Background grid line intensity |
| Frame contrast | `border` | `0.16` | `0.05–0.35` | Border contrast |

### Persistence

The form validates settings before writing them to the panel's `.env` file. Save and reload to apply changes. Configuration is shared across the installation rather than stored as an individual palette for each user.

Each key maps to `CARBON_GRID_` followed by its uppercase name. For example, to adjust the accents manually:

```dotenv
CARBON_GRID_ACCENT="#f43f5e"
CARBON_GRID_SECONDARY="#fb923c"
CARBON_GRID_LIGHT_ACCENT="#be123c"
CARBON_GRID_LIGHT_SECONDARY="#c2410c"
CARBON_GRID_RADIUS=6
CARBON_GRID_SIDEBAR=248
```

Keep color values quoted when editing `.env`. If you edit this file manually and the panel uses cached configuration, refresh that cache according to your installation's procedure. If any configuration value fails validation, the theme falls back to the complete set of defaults.

## Identifiers and integration

| Purpose | Identifier |
| --- | --- |
| Display name | `Carbon Grid` |
| Plugin ID and installed directory | `carbon-grid` |
| PHP namespace | `CarbonGrid` |
| Class | `CarbonGridPlugin` |
| Configuration | `config/carbon-grid.php` and the `carbon-grid` key |
| Environment variables | `CARBON_GRID_*` |
| CSS variables | `--cg-*` |
| Activation marker | `carbon-grid-active` |
| Dynamic style element | `carbon-grid-variables` |
| Pelican CSS entry point | `plugins/carbon-grid/resources/css/theme.css` |
| Recovery stylesheet | `carbon-grid-fallback` (used only if the Vite entry is unavailable) |

The theme leaves `register()` and `boot()` empty and exposes its styles, colors, and marker through `HasTheme`. It includes no database migrations or remote font resources in its CSS. When Laravel cannot resolve the compiled Carbon Grid entry, the native theme hook loads the packaged, scoped CSS directly. This prevents the missing theme asset from blocking page rendering after a panel update. A normal rebuild restores the compiled Vite stylesheet automatically.

The manifest retains a Pelican Hub update URL. Its availability and publication have not been verified; including it does not guarantee automatic updates. Publishing a repository or generating a ZIP does not publish that update channel by itself.

## Development and packaging

```text
carbon-grid/
├── plugin.json
├── src/CarbonGridPlugin.php
├── config/carbon-grid.php
├── resources/css/theme.css
├── docs/images/                  # Four original screenshots
├── tests/                       # Contract checks and browser CSS integration
├── tools/package.py             # Installable ZIP, source archive, and checksums
├── build/                       # Generated packages
├── README.md
├── CHANGELOG.md
└── LICENSE
```

From the project root, with Node.js, Python 3.10+, and Chrome/Chromium available:

```sh
php tests/vite-fallback.test.php
node --test tests/theme-switcher.test.mjs tests/browser-css.test.mjs
python tools/package.py
```

The browser test detects Chrome/Chromium on Linux and Chrome/Edge in common Windows locations. You can specify an executable through `CHROME_BIN`.

The packaging tool generates:

- `build/Carbon-Grid-0.5.5.zip`: the installable plugin, documentation, license, and screenshots.
- `build/Carbon-Grid-0.5.5-source.zip`: everything above, plus tests and tools.
- `build/SHA256SUMS.txt`: SHA-256 checksums for both ZIP archives.

Screenshots are included in **both packages**, so the README remains usable after extraction. Packages are not recursively included inside themselves.

The `--repository owner/repository` option also generates `build/update.json` with an expected `v0.5.5` release URL. It does not create that release, upload files, or change the manifest URL. Use it only when preparing an actual distribution channel.

The included tests check the manifest, theme registration, and computed styles on minimal pages in light mode, dark mode, and with the theme inactive. They do not replace full testing within Pelican or certify every third-party plugin.

## Troubleshooting

| Symptom | What to check |
| --- | --- |
| HTTP 500 after a Pelican update (`Unable to locate file in Vite manifest`) | Update to v0.5.5. It falls back to the packaged stylesheet if the Carbon Grid entry is unavailable. To restore compiled assets, run `yarn install && yarn build && php artisan optimize:clear` in the Pelican installation directory. |
| The theme does not appear | Confirm theme API compatibility, use the correct installable ZIP, and check that the plugin is enabled. |
| The appearance is not applied | Select Carbon Grid in the native theme switcher, reload, and check browser CSS support. |
| Settings are not saved | Check that the panel process can write to its `.env` file; the plugin displays a notification if saving fails. |
| Changes are not visible | Save and reload. If you edited `.env` manually, check the panel's configuration cache. |
| Colors revert to defaults | Ensure all colors use `#RRGGBB` and numeric settings stay within their accepted ranges. |
| The appearance differs from the screenshots | The screenshots use a customized palette and show other plugins and data from a specific installation. |
| README images do not load | Keep `docs/images/` alongside the README; do not copy only the Markdown file. |

## License

Distributed under the [MIT license](LICENSE). Copyright © 2026 BernyC. See the [changelog](CHANGELOG.md).

## Pelican 1.x compatibility note

Carbon Grid v0.5.5 targets Pelican `^1.0.0` and addresses a missing Vite manifest entry observed on Pelican 1.0.1 after updating the panel. Automated tests verify the missing-entry fallback; full live-panel testing remains pending. Existing screenshots and static CSS fixtures do not certify all new rc.5 views. Verify signed-in devices, Filament 2FA, schedule forms, async file loading, Monaco light/dark mode, mobile console scrolling and permission-restricted accounts on staging. Keep Carbon Grid v0.5.2 for rc.4. The older v0.5.2 ZIPs tracked under `build/` are historical; download the current artifacts from GitHub Releases. Pelican Hub publication is separate.
