<?php

declare(strict_types=1);

// Isolated regression test: use the real plugin with small stand-ins for Pelican/Laravel.
namespace App\Contracts\Plugins {
    interface HasPluginSettings {}
    interface HasTheme {}
}
namespace App\Traits {
    trait EnvironmentWriterTrait {}
}
namespace Filament\Contracts {
    interface Plugin {}
}
namespace Filament\View {
    final class PanelsRenderHook {
        public const HEAD_END = 'panels::head.end';
    }
}
namespace Illuminate\Foundation {
    class ViteException extends \RuntimeException {}
}
namespace Illuminate\Support {
    final class HtmlString {
        public function __construct(private string $html) {}
        public function __toString(): string { return $this->html; }
    }
}
namespace Illuminate\Support\Facades {
    use Illuminate\Foundation\ViteException;

    final class Vite {
        public static string $state = 'available';

        public static function asset(string $entry): string {
            if ($entry !== 'plugins/carbon-grid/resources/css/theme.css') {
                throw new \LogicException('Unexpected asset entry');
            }
            return match (self::$state) {
                'available' => '/build/assets/theme-hash.css',
                'missing-entry' => throw new ViteException('Unable to locate file in Vite manifest'),
                'missing-manifest' => throw new ViteException('Vite manifest not found'),
                default => throw new \LogicException('Unexpected Vite failure'),
            };
        }
    }

    final class Validator {
        public static function make(array $data, array $rules): object {
            return new class {
                public function fails(): bool { return false; }
            };
        }
    }
}
namespace CarbonGrid {
    function config(string $key, array $default = []): array {
        return $default;
    }
}
namespace {
    use CarbonGrid\CarbonGridPlugin;
    use Filament\View\PanelsRenderHook;
    use Illuminate\Support\Facades\Vite;

    require __DIR__ . '/../src/CarbonGridPlugin.php';

    function check(bool $condition, string $message): void {
        if (!$condition) {
            throw new \RuntimeException($message);
        }
    }

    $plugin = new CarbonGridPlugin();
    $renderHead = $plugin->getThemeRenderHooks()[PanelsRenderHook::HEAD_END];
    $sourceCss = file_get_contents(__DIR__ . '/../resources/css/theme.css');
    check(is_string($sourceCss) && $sourceCss !== '', 'Packaged CSS missing');

    check($plugin->getThemeViteEntry() === 'plugins/carbon-grid/resources/css/theme.css', 'Compiled entry was not retained');
    $html = (string) $renderHead();
    check(str_contains($html, 'carbon-grid-active'), 'Active marker missing');
    check(str_contains($html, 'carbon-grid-variables'), 'Theme variables missing');
    check(!str_contains($html, 'carbon-grid-fallback'), 'Unnecessary fallback in normal mode');

    foreach (['missing-entry', 'missing-manifest'] as $state) {
        Vite::$state = $state;
        check($plugin->getThemeViteEntry() === null, "$state must not be passed to Filament");
        $html = (string) $renderHead();
        check(str_contains($html, '<style id="carbon-grid-fallback">' . $sourceCss . '</style>'), "$state did not use packaged CSS");
        check(str_contains($html, 'carbon-grid-variables'), "$state lost theme variables");
    }

    Vite::$state = 'available';
    check($plugin->getThemeViteEntry() !== null, 'Compiled assets did not recover after a rebuild');
    check(!str_contains((string) $renderHead(), 'carbon-grid-fallback'), 'Fallback persisted after recovery');

    Vite::$state = 'unexpected';
    try {
        $plugin->getThemeViteEntry();
        throw new \RuntimeException('Unexpected errors must not be silently swallowed');
    } catch (\LogicException $exception) {
        check($exception->getMessage() === 'Unexpected Vite failure', 'Wrong exception propagated');
    }

    echo "Vite recovery regression checks passed.\n";
}
