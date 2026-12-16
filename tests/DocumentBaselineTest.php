<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Eightfold\HtmlBuilder\Document;

use Eightfold\HtmlBuilder\Element;
use Eightfold\HtmlBuilder\EmptyElement;

use Eightfold\HtmlBuilder\Components\PageTitle;

use Eightfold\EfqsContracts\SubclassRationale;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
final class DocumentBaselineTest extends TestCase
{
    #[Test]
    public function adding_lang_to_html_props_overrides_create(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html class="dark-theme" lang="fr"><head><title>Second | First</title><meta charset="utf-8"></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create(
            PageTitle::create(['Second', 'First']),
            'en-us'
        )->htmlProps('class dark-theme', 'lang fr');

        parent::assertSame(
            $expected,
            $result
        );
    }

    #[Test]
    public function can_add_properties_to_html_element(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html class="dark-theme" lang="en"><head><title>Second | First</title><meta charset="utf-8"></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create(
            PageTitle::create(['Second', 'First'])
        )->htmlProps('class dark-theme');

        parent::assertSame(
            $expected,
            $result
        );
    }

    #[Test]
    public function can_add_properties_to_body_element(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="en"><head><title>Second | First</title><meta charset="utf-8"></head><body id="hello" class="world" style="color: #000;"></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create(
            PageTitle::create(['Second', 'First'])
        )->bodyProps('style color: #000;', 'class world', 'id hello');

        parent::assertSame(
            $expected,
            $result
        );
    }

    #[Test]
    public function can_use_page_title(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="en"><head><title>Second | First</title><meta charset="utf-8"></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create(
            PageTitle::create(['Second', 'First'])
        );

        parent::assertSame(
            $expected,
            $result
        );
    }

    #[Test]
    public function is_stringable(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="fr"><head><title>title</title><meta charset="ascii"><link rel="stylesheet" href="style.css"><script src="script.js"></script></head><body><p>paragraph content</p></body></html>
        html;
        // phpcs:disable

        $result = (string) Document::create('title', 'fr', 'ascii')->head(
            EmptyElement::link()->props('rel stylesheet', 'href style.css'),
            Element::script()->props('src script.js')
        )->body(
            Element::p('paragraph content')
        );

        parent::assertSame($expected, $result);
    }

    #[Test]
    public function can_have_body(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="fr"><head><title>title</title><meta charset="ascii"><link rel="stylesheet" href="style.css"><script src="script.js"></script></head><body><p>paragraph content</p></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create('title', 'fr', 'ascii')->head(
            EmptyElement::link()->props('rel stylesheet', 'href style.css'),
            Element::script()->props('src script.js')
        )->body(
            Element::p('paragraph content')
        );

        parent::assertSame($expected, $result);
    }

    #[Test]
    public function can_have_head(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="fr"><head><title>title</title><meta charset="ascii"><link rel="stylesheet" href="style.css"><script src="script.js"></script></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create('title', 'fr', 'ascii')->head(
            EmptyElement::link()->props('rel stylesheet', 'href style.css'),
            Element::script()->props('src script.js')
        );

        parent::assertSame($expected, $result);
    }

    #[Test]
    public function can_change_lang_and_char_set(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="fr"><head><title>title</title><meta charset="ascii"></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create('title', 'fr', 'ascii');

        parent::assertSame($expected, $result);
    }

    #[Test]
    public function has_baseline(): void // phpcs:ignore
    {
        // phpcs:disable
        $expected = <<<html
        <!doctype html>
        <html lang="en"><head><title>title</title><meta charset="utf-8"></head><body></body></html>
        html;
        // phpcs:enable

        $result = (string) Document::create('title');

        parent::assertSame($expected, $result);
    }
}
