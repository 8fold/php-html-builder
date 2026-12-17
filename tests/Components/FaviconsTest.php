<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Tests\Components;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Eightfold\HtmlBuilder\Components\Favicons;

use Eightfold\HtmlBuilder\Components\FaviconMetroColors;

use Eightfold\EfqsContracts\SubclassRationale;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
final class FaviconsTest extends TestCase
{
    #[Test]
    public function can_use_default(): void
    {
        $expected = file_get_contents(__DIR__ . '/favicons-default.xml');

        $result = (string) Favicons::create();

        parent::assertSame(
            $expected,
            $result . "\n"
        );
    }

    #[Test]
    public function can_set_theme_color(): void
    {
        $expected = file_get_contents(__DIR__ . '/favicons-theme-color.xml');

        $result = (string) Favicons::create(
            themeColor: '#000000'
        );

        parent::assertSame(
            $expected,
            $result . "\n"
        );
    }

    #[Test]
    public function can_use_subfolder(): void
    {
        $expected = file_get_contents(__DIR__ . '/favicons-subfolder.xml');

        $result = (string) Favicons::create('/subfolder');

        parent::assertSame(
            $expected,
            $result . "\n"
        );
    }

    #[Test]
    public function can_use_custom_app_name(): void
    {
        $expected = file_get_contents(__DIR__ . '/favicons-app-name.xml');

        $result = (string) Favicons::create()->withAppName('Override page title');

        parent::assertSame(
            $expected,
            $result . "\n"
        );
    }

    #[Test]
    public function can_use_windows_metro_settings(): void
    {
        $expected = file_get_contents(__DIR__ . '/favicons-windows-metro.xml');

        $result = (string) Favicons::create()->withMetro(useWhite: true);

        parent::assertSame(
            $expected,
            $result . "\n"
        );

        $expected = file_get_contents(
            __DIR__ . '/favicons-windows-metro-tile-color.xml'
        );

        $result = (string) Favicons::create()->withMetro(
            FaviconMetroColors::Teal
        );

        parent::assertSame(
            $expected,
            $result . "\n"
        );

        $expected = file_get_contents(
            __DIR__ . '/favicons-windows-metro-tile-color-white.xml'
        );

        $result = (string) Favicons::create()->withMetro(
            '#ffffff'
        );

        parent::assertSame(
            $expected,
            $result . "\n"
        );
    }
}
