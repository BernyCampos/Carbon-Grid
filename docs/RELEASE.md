# Carbon Grid v0.5.4 — Pelican 1.x compatibility

**Panel constraint:** `^1.0.0` · **Plugin API:** 1 · **Panels:** admin, app, server.

- Allow stable Pelican 1.x versions, excluding 2.0.0.
- Preserve scoped theme assets and existing settings. No panel core changes, migrations or new dependencies.
- Official theme and settings contracts are unchanged between rc.5 and 1.0.0.
- Automated syntax, CSS, theme isolation and archive checks must pass before release; live 1.0.0 and later minor version testing remains pending.

Install `Carbon-Grid-0.5.4.zip`; the update feed lists the 1.0.0 target. Pelican Hub publication is separate. Keep v0.5.3 for rc.5.

## Previous release

# Carbon Grid v0.5.3 — Pelican Panel rc.5 compatibility

**Pelican target:** `1.0.0-rc.5` (released 6 December 2026) · **Plugin API:** 1 · **Panels:** `admin`, `app`, `server`.

## Changes

- Bump the strict `panel_version`, package version, theme marker, tests and distribution metadata for rc.5.
- Confirm Pelican's upstream `HasTheme`, `HasPluginSettings`, `ThemeService`, and `EnvironmentWriterTrait` interfaces are unchanged from rc.4.
- Preserve Carbon Grid's original geometric design, scoped styles, dark/light palettes and saved settings, without modifying Filament core.
- Add GitHub Actions checks for PHP syntax, Node.js theme contract, Chromium scoped CSS, ZIP integrity and checksums.

## Downloads

- `Carbon-Grid-0.5.3.zip` — installable plugin.
- `Carbon-Grid-0.5.3-source.zip` — source code, tests and documentation.
- `SHA256SUMS.txt` — archive hashes.
- `update.json` — GitHub release artifact for the rc.5 version; the official Pelican Hub feed must be updated separately.

## Validation

Automated checks run before publication. Full real-panel rc.5 testing remains pending for signed-in devices, Filament 2FA, schedules, delayed file listing, Monaco dark mode, mobile console touch scrolling, restricted roles, theme switching, installation and uninstall. Existing rc.4 screenshots are not rc.5 verification. Keep Carbon Grid v0.5.2 for rc.4.
