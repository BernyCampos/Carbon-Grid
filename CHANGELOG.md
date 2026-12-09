# Changelog

## 0.5.4 — Pelican Panel 1.x compatibility

- Declare `panel_version: ^1.0.0` and preserve plugin API 1.
- Keep existing scoped CSS, theme selector and appearance settings.
- Official theme and settings contracts are unchanged between rc.5 and 1.0.0. Live testing remains pending.

## 0.5.3 — Pelican Panel v1.0.0-rc.5 compatibility (2026-12-06)

- Update strict panel version, theme version, active selector marker, tests and package generator.
- Verify Pelican rc.4/rc.5 keep the native theme/settings contracts and ThemeService unchanged.
- Retain Carbon's scoped CSS, native Filament styles, light/dark palettes, settings and presets.
- Add CI for PHP 8.4/8.5 syntax, Node tests, Chromium CSS regression and distributable archive checks.
- No changes to panel core, migrations, permissions or existing appearance. Full rc.5 live testing remains pending.


## 0.5.2 — Documentation refresh (2026-11-30)

- Rebuilt the README from the implementation and included four original screenshots.
- Translated the entire README into English, including navigation, tables and image descriptions.
- Included README images in both installable and source packages.
- Documented configuration defaults, limits, presets, integration and validation scope.
- Added Windows browser detection and CHROME_BIN support to the existing CSS test.
- Audited Carbon Grid identifiers and rebuilt distribution checksums.

## 0.5.2

- Initial Carbon Grid release with architectural micro-grid canvas and solid framed surfaces
- Independent light and dark palettes with four built-in presets
- Scoped CSS variables (`--cg-*`) isolated to active theme sessions
