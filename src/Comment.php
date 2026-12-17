<?php

declare(strict_types=1);

namespace Eightfold\HtmlBuilder;

use Stringable;

final class Comment implements Stringable
{
    public static function create(string $content): static
    {
        return new static($content);
    }

    final private function __construct(private string $content)
    {
    }

    public function __toString(): string
    {
        return "\n" . '<!-- ' . $this->content . ' -->' . "\n";
    }
}
