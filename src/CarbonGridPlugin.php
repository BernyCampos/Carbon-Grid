<?php

declare(strict_types=1);

namespace CarbonGrid;

use App\Contracts\Plugins\HasPluginSettings;
use App\Contracts\Plugins\HasTheme;
use App\Traits\EnvironmentWriterTrait;
use Filament\Contracts\Plugin;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Notifications\Notification;
use Filament\Panel;
use Filament\Schemas\Components\Section;
use Filament\Support\Colors\Color;
use Filament\View\PanelsRenderHook;
use Illuminate\Foundation\ViteException;
use Illuminate\Support\Facades\Validator;
use Illuminate\Support\Facades\Vite;
use Illuminate\Support\HtmlString;
use Throwable;

final class CarbonGridPlugin implements Plugin, HasPluginSettings, HasTheme
{
    use EnvironmentWriterTrait;

    public function getId(): string
    {
        return 'carbon-grid';
    }

    public function register(Panel $panel): void
    {
    }

    private const THEME_ENTRY = 'plugins/carbon-grid/resources/css/theme.css';

    public function getThemeViteEntry(): string|array|null
    {
        try {
            // Panel updates can replace public/build with a manifest lacking plugin assets.
            Vite::asset(self::THEME_ENTRY);

            return self::THEME_ENTRY;
        } catch (ViteException) {
            // Do not pass an unresolved entry to Filament's Vite renderer.
            return null;
        }
    }

    public function getThemeColors(): array
    {
        $settings = self::settings();

        return [
            'primary' => Color::hex($settings['accent']),
            'success' => Color::hex($settings['success']),
            'warning' => Color::hex($settings['warning']),
            'danger' => Color::hex($settings['danger']),
            'info' => Color::hex($settings['secondary']),
        ];
    }

    public function getThemeFont(): ?string
    {
        return null;
    }

    public function getThemeRenderHooks(): array
    {
        return [
            PanelsRenderHook::HEAD_END => fn (): HtmlString => new HtmlString(
                '<meta name="carbon-grid-active" content="0.5.5">'
                . '<style id="carbon-grid-variables">' . self::cssVariables(self::settings()) . '</style>'
                . ($this->getThemeViteEntry() === null ? self::fallbackStyles() : '')
            ),
        ];
    }

    private static function fallbackStyles(): string
    {
        // The packaged stylesheet is standalone, scoped and has no remote imports.
        $path = dirname(__DIR__) . '/resources/css/theme.css';
        $css = is_readable($path) ? @file_get_contents($path) : false;

        // An incomplete installation must not prevent the native panel from rendering.
        if ($css === false || $css === '' || stripos($css, '</style') !== false) {
            return '';
        }

        return '<style id="carbon-grid-fallback">' . $css . '</style>';
    }

    private const DEFAULTS = [
        'light_bg' => '#f4f3ef',
        'light_surface' => '#ffffff',
        'light_accent' => '#d94e1f',
        'light_secondary' => '#2563eb',
        'light_text' => '#14161a',
        'light_muted' => '#575d69',
        'light_danger' => '#c81e3a',
        'light_success' => '#137a4b',
        'light_warning' => '#a15c07',
        'bg' => '#0d0e11',
        'surface' => '#16181d',
        'accent' => '#ff7a3d',
        'danger' => '#fb7185',
        'success' => '#34d399',
        'warning' => '#fbbf24',
        'secondary' => '#60a5fa',
        'text' => '#f1f3f5',
        'muted' => '#8f96a3',
        'opacity' => 0.96,
        'blur' => 6,
        'radius' => 6,
        'sidebar' => 248,
        'font' => 14,
        'glow' => 0.14,
        'border' => 0.16,
    ];

    private const LABELS = [
        'light_bg' => 'Canvas background',
        'light_surface' => 'Panel surface',
        'light_accent' => 'Primary signal',
        'light_secondary' => 'Secondary marker',
        'light_text' => 'Primary ink',
        'light_muted' => 'Muted ink',
        'light_danger' => 'Danger',
        'light_success' => 'Success',
        'light_warning' => 'Warning',
        'danger' => 'Danger',
        'success' => 'Success',
        'warning' => 'Warning',
        'bg' => 'Canvas background',
        'surface' => 'Panel surface',
        'accent' => 'Primary signal',
        'secondary' => 'Secondary marker',
        'text' => 'Primary ink',
        'muted' => 'Muted ink',
        'opacity' => 'Surface density',
        'blur' => 'Overlay frost (px)',
        'radius' => 'Corner chamfer (px)',
        'sidebar' => 'Sidebar width (px)',
        'font' => 'Base text size (px)',
        'glow' => 'Grid intensity',
        'border' => 'Frame contrast',
    ];

    private const RANGES = [
        'opacity' => [0.35, 1],
        'blur' => [0, 48],
        'radius' => [4, 32],
        'sidebar' => [200, 320],
        'font' => [12, 18],
        'glow' => [0, 0.5],
        'border' => [0.05, 0.35],
    ];

    private static function rules(): array
    {
        $rules = [];
        foreach (self::DEFAULTS as $key => $value) {
            $rules[$key] = isset(self::RANGES[$key])
                ? ['required', 'numeric', 'min:' . self::RANGES[$key][0], 'max:' . self::RANGES[$key][1]]
                : ['required', 'string', 'regex:/^#[0-9a-fA-F]{6}$/'];
        }
        return $rules;
    }

    private static function settings(): array
    {
        $configured = config('carbon-grid', []);
        $configured = is_array($configured) ? array_intersect_key($configured, self::DEFAULTS) : [];
        $values = array_replace(self::DEFAULTS, $configured);

        return Validator::make($values, self::rules())->fails() ? self::DEFAULTS : $values;
    }

    private static function cssVariables(array $values): string
    {
        $css = 'html:has(meta[name="carbon-grid-active"]) {';
        foreach (self::DEFAULTS as $key => $default) {
            $unit = in_array($key, ['blur', 'radius', 'sidebar', 'font'], true) ? 'px' : '';
            $value = isset(self::RANGES[$key]) ? (float) $values[$key] : $values[$key];
            $css .= '--cg-' . $key . ':' . $value . $unit . ';';
        }
        foreach ([50 => 94, 100 => 88, 200 => 72, 300 => 52, 400 => 26, 500 => 0] as $shade => $white) {
            $css .= '--primary-' . $shade . ':color-mix(in srgb,var(--cg-accent),white ' . $white . '%);';
        }
        foreach ([600 => 14, 700 => 28, 800 => 42, 900 => 58, 950 => 72] as $shade => $black) {
            $css .= '--primary-' . $shade . ':color-mix(in srgb,var(--cg-accent),black ' . $black . '%);';
        }
        return $css . '}';
    }

    public function getSettingsFormData(): array
    {
        return self::settings();
    }

    public function getSettingsForm(): array
    {
        $palette = [];
        $lightPalette = [];
        $appearance = [];

        foreach (self::DEFAULTS as $key => $default) {
            if (isset(self::RANGES[$key])) {
                $appearance[] = TextInput::make($key)
                    ->label(self::LABELS[$key])
                    ->numeric()
                    ->minValue(self::RANGES[$key][0])
                    ->maxValue(self::RANGES[$key][1])
                    ->step(in_array($key, ['opacity', 'glow', 'border'], true) ? 0.01 : 1)
                    ->required()
                    ->default($default);
            } else {
                $field = ColorPicker::make($key)
                    ->label(self::LABELS[$key])
                    ->rules(['regex:/^#[0-9a-fA-F]{6}$/'])
                    ->required()
                    ->default($default);

                if (str_starts_with($key, 'light_')) {
                    $lightPalette[] = $field;
                } else {
                    $palette[] = $field;
                }
            }
        }

        return [
            Select::make('preset')
                ->label('Starting palette')
                ->options([
                    'custom' => 'Custom',
                    'amber' => 'Signal Amber',
                    'cobalt' => 'Blueprint Cobalt',
                    'emerald' => 'Phosphor Mint',
                    'crimson' => 'Studio Crimson',
                ])
                ->default('custom')
                ->live()
                ->afterStateUpdated(function ($state, $set): void {
                    $presets = [
                        'amber' => [],
                        'cobalt' => [
                            'accent' => '#38bdf8',
                            'secondary' => '#818cf8',
                            'light_accent' => '#0369a1',
                            'light_secondary' => '#4338ca',
                        ],
                        'emerald' => [
                            'accent' => '#34d399',
                            'secondary' => '#2dd4bf',
                            'glow' => 0.12,
                            'light_accent' => '#047857',
                            'light_secondary' => '#0f766e',
                        ],
                        'crimson' => [
                            'accent' => '#f43f5e',
                            'secondary' => '#fb923c',
                            'light_accent' => '#be123c',
                            'light_secondary' => '#c2410c',
                        ],
                    ];

                    if (!array_key_exists($state ?? '', $presets)) {
                        return;
                    }

                    foreach (array_replace(self::DEFAULTS, $presets[$state]) as $key => $value) {
                        $set($key, $value);
                    }
                })
                ->helperText('Choose a starting point, then fine-tune your palette. Save and reload to apply globally.'),
            Section::make('Dark palette')
                ->description('Used when Pelican dark mode is active.')
                ->schema($palette)
                ->columns(3),
            Section::make('Light palette')
                ->description('Used automatically when Pelican light mode is active.')
                ->schema($lightPalette)
                ->columns(3),
            Section::make('Grid & structure')
                ->description('Tune surface density, frame contrast and proportions.')
                ->schema($appearance)
                ->columns(3),
        ];
    }

    public function saveSettings(array $data): void
    {
        $validated = Validator::make($data, self::rules())->validate();
        $environment = [];

        foreach ($validated as $key => $value) {
            $environment['CARBON_GRID_' . strtoupper($key)] = $value;
        }

        try {
            $this->writeToEnvironment($environment);
        } catch (Throwable $exception) {
            report($exception);
            Notification::make()
                ->title('Could not save Carbon Grid settings')
                ->body('Check that the panel can write to its .env file.')
                ->danger()
                ->send();
            return;
        }

        config()->set('carbon-grid', $validated);
        Notification::make()
            ->title('Appearance saved. Reload the page to apply your changes.')
            ->success()
            ->send();
    }

    public function boot(Panel $panel): void
    {
    }
}