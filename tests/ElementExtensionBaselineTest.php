<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Tests;

use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

use Eightfold\HtmlBuilder\Tests\Extensions\ElementExtension;

use Eightfold\EfqsContracts\SubclassRationale;

#[SubclassRationale('PHPUnit test harness requires extending the test case base.')]
class ElementExtensionBaselineTest extends TestCase
{
    #[Test]
    public function has_ordered_properties(): void // phpcs:ignore
    {
        // phpcs:disable
        $exptected = <<<html
        <a is="link" id="unique" class="some-style" href="https://8fold.pro" data-testing="test" required>link</a>
        html;
        // phpcs:enable

        $result = (string) ElementExtension::a('link')->props(
            'required required',
            'href https://8fold.pro',
            'class some-style',
            'id unique',
            'data-testing test',
            'is link'
        );

        parent::assertSame($exptected, $result);
    }
}
