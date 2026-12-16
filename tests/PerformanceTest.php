<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Eightfold\HtmlBuilder\Tests\Extensions\ElementExtension;

use Eightfold\HtmlBuilder\Document;
use Eightfold\HtmlBuilder\Element;
use Eightfold\HtmlBuilder\Comment;

use Eightfold\EfqsContracts\SubclassRationale;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
final class PerformanceTest extends TestCase
{
    /**
     * @return list<Element|Comment> [description]
     */
    private function head(): array
    {
        $head = [];
        for ($i = 0; $i < 10; $i++) {
            if ($i > 2 and $i < 8) {
                $head[] = Comment::create(strval($i));
            }
            $head[] = Element::meta()->props("id {$i}");
        }
        return $head;
    }

    /**
     * @return list<Element|Comment> [description]
     */
    private function body(): array
    {
        $body = [];
        for ($i = 0; $i < 10; $i++) {
            if ($i > 1 and $i < 9) {
                $body[] = Comment::create(strval($i));
            }
            $body[] = Element::p("Hello, {$i}!");
        }
        return $body;
    }

    #[Test]
    public function document_is_speedy(): void // phpcs:ignore
    {
        $start = hrtime(true);

        $result = (string) Document::create('title of my site')
            ->head(...$this->head())
            ->body(...$this->body()) . "\n";

        $end = hrtime(true);

        $expected = file_get_contents(__DIR__ . '/performance.html');

        parent::assertSame($expected, $result);

        $elapsed = $end - $start;
        $ms      = $elapsed / 1e+6;

        parent::assertLessThan(1, $ms);
    }

    #[Test]
    public function document_is_small(): void // phpcs:ignore
    {
        $start = memory_get_usage();

        $result = (string) Document::create('title of my site')
            ->head(...$this->head())
            ->body(...$this->body()) . "\n";

        $end = memory_get_usage();

        $expected = file_get_contents(__DIR__ . '/performance.html');

        parent::assertSame($expected, $result);

        $used = $end - $start;
        $kb   = round($used / 1024.2);

        parent::assertLessThan(66, $kb);
    }
}
