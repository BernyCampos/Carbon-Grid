import test from 'node:test';
import assert from 'node:assert/strict';
import { existsSync, readFileSync, writeFileSync, mkdtempSync, rmSync } from 'node:fs';
import { tmpdir } from 'node:os';
import { join } from 'node:path';
import { pathToFileURL } from 'node:url';
import { spawnSync } from 'node:child_process';

const css = readFileSync(new URL('../resources/css/theme.css', import.meta.url), 'utf8');

function findChrome() {
    if (process.env.CHROME_BIN && existsSync(process.env.CHROME_BIN)) return process.env.CHROME_BIN;
    if (process.platform === 'win32') {
        for (const base of [process.env.PROGRAMFILES, process.env['PROGRAMFILES(X86)'], process.env.LOCALAPPDATA].filter(Boolean)) {
            for (const relative of ['Google/Chrome/Application/chrome.exe', 'Microsoft/Edge/Application/msedge.exe']) {
                const candidate = join(base, relative);
                if (existsSync(candidate)) return candidate;
            }
        }
    }
    for (const name of ['google-chrome', 'google-chrome-stable', 'chromium', 'chromium-browser']) {
        const found = spawnSync('which', [name], { encoding: 'utf8' });
        if (found.status === 0) return found.stdout.trim();
    }
    throw new Error('Headless Chrome/Chromium is required for the scoped CSS regression test.');
}

function renderWithChrome(chrome, dir, active, dark) {
    const file = join(dir, (active ? 'carbon' : 'native') + '-' + (dark ? 'dark' : 'light') + '.html');
    const html = '<!DOCTYPE html><html class="' + (dark ? 'dark' : '') + '"><head>'
        + (active ? '<meta name="carbon-grid-active" content="0.5.2">' : '')
        + '<style>html{'
        + '--cg-bg:#0d0e11;--cg-surface:#16181d;--cg-accent:#ff7a3d;'
        + '--cg-secondary:#60a5fa;--cg-text:#f1f3f5;--cg-muted:#8f96a3;'
        + '--cg-danger:#fb7185;--cg-success:#34d399;--cg-warning:#fbbf24;'
        + '--cg-light_bg:#f4f3ef;--cg-light_surface:#ffffff;'
        + '--cg-light_accent:#d94e1f;--cg-light_secondary:#2563eb;'
        + '--cg-light_text:#14161a;--cg-light_muted:#575d69;'
        + '--cg-light_danger:#c81e3a;--cg-light_success:#137a4b;'
        + '--cg-light_warning:#a15c07;--cg-opacity:0.96;--cg-blur:6px;'
        + '--cg-radius:6px;--cg-sidebar:248px;--cg-font:14px;'
        + '--cg-glow:0.14;--cg-border:0.16;}</style>'
        + '<style>' + css + '</style></head>'
        + '<body><div class="fi-layout"><section class="fi-section">Test card</section></div>'
        + '<script>const root=getComputedStyle(document.documentElement);'
        + 'const card=getComputedStyle(document.querySelector(".fi-section"));'
        + 'document.body.setAttribute("data-check",btoa(JSON.stringify({'
        + 'fill:root.getPropertyValue("--cg-fill").trim(),'
        + 'round:root.getPropertyValue("--cg-round").trim(),'
        + 'activeBackground:root.getPropertyValue("--cg-bg").trim(),'
        + 'radius:card.borderTopLeftRadius,cardBackground:card.backgroundColor'
        + '})));</script></body></html>';
    writeFileSync(file, html, 'utf8');
    const proc = spawnSync(chrome, [
        '--headless=new', '--no-sandbox', '--disable-gpu',
        '--user-data-dir=' + join(dir, 'browser-profile'),
        '--disable-dev-shm-usage', '--disable-software-rasterizer',
        '--dump-dom', pathToFileURL(file).href,
    ], { encoding: 'utf8', timeout: 25000, maxBuffer: 2_000_000 });
    assert.equal(proc.status, 0, 'Chrome fixture failed: ' + proc.stderr?.slice(-900));
    const match = proc.stdout.match(/data-check="([^"]+)"/);
    assert.ok(match, 'Chrome omitted computed-style report: ' + proc.stdout.slice(-700));
    return JSON.parse(Buffer.from(match[1], 'base64').toString('utf8'));
}

test('Chrome computes Carbon Grid variables and restores native styles without theme', () => {
    const chrome = findChrome();
    const dir = mkdtempSync(join(tmpdir(), 'carbon-css-'));
    try {
        const dark = renderWithChrome(chrome, dir, true, true);
        assert.ok(dark.fill.includes('color-mix('), JSON.stringify(dark));
        assert.ok(dark.round.includes('clamp('), JSON.stringify(dark));
        assert.equal(dark.radius, '6px', JSON.stringify(dark));
        assert.equal(dark.activeBackground, '#0d0e11', JSON.stringify(dark));

        const light = renderWithChrome(chrome, dir, true, false);
        assert.equal(light.activeBackground, '#f4f3ef', JSON.stringify(light));
        assert.equal(light.radius, '6px', JSON.stringify(light));

        const native = renderWithChrome(chrome, dir, false, true);
        assert.equal(native.fill, '', JSON.stringify(native));
        assert.equal(native.radius, '0px', JSON.stringify(native));
    } finally {
        rmSync(dir, { recursive: true, force: true });
    }
});
