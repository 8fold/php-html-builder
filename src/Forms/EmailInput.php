<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Forms;

use Stringable;
use Deprecated;

use Eightfold\HtmlBuilder\Element;
use Eightfold\HtmlBuilder\EmptyElement;
use Eightfold\HtmlBuilder\PropertyInterface;

use Eightfold\HtmlBuilder\Forms\ControlProperties;

final class EmailInput implements Stringable
{
    private string $id;

    /**
     * @var list<string>
     */
    private array $containerProperties = [];

    /**
     * @var list<string>
     */
    private array $labelProperties = [];

    /**
     * @var list<string>
     */
    private array $inputProperties = [];

    /**
     * @var list<string|Stringable>
     */
    private array $content = [];

    public static function create(
        string|Stringable $label,
        string|Stringable $name,
        string $value = '',
        string|PropertyInterface $warningMessage = ''
    ): self {
        return new self($label, $name, $value, $warningMessage);
    }

    final private function __construct(
        private readonly string|Stringable $label,
        private readonly string|Stringable $name,
        private readonly string $value,
        private readonly string|PropertyInterface $warningMessage = ''
    ) {
        $this->id = (string) $name;
    }

    public function id(string $id): self
    {
        $this->id = $id;
        return $this;
    }

    /**
     * Sets properties on this component's outermost div, not the input.
     */
    public function containerProps(string ...$properties): self
    {
        $this->containerProperties = array_values($properties);
        return $this;
    }

    #[Deprecated(message: 'Use containerProps() instead.', since: '5.0')]
    public function wrapperProps(string ...$properties): self
    {
        return $this->containerProps(...$properties);
    }

    public function labelProps(string ...$properties): self
    {
        $this->labelProperties = array_values($properties);
        return $this;
    }

    public function inputProps(string ...$properties): self
    {
        $this->inputProperties = array_values($properties);
        return $this;
    }

    public function content(string|Stringable ...$content): self
    {
        $this->content = array_values($content);
        return $this;
    }

    private function warningMessage(): string
    {
        if ($this->warningMessage === '') {
            return '';
        }

        if (is_string($this->warningMessage)) {
            return (string) Element::p($this->warningMessage)->props(
                'id ' . $this->id . '-warning'
            );
        }

        $warning = clone $this->warningMessage;

        return (string) $warning->prop('id ' . $this->id . '-warning');
    }

    /**
     * @return list<string>
     */
    private function inputProperties(bool $noWarning): array
    {
        $properties = array_values(array_filter(
            $this->inputProperties,
            static fn(string $property): bool =>
                strtolower(explode(' ', $property, 2)[0]) !== 'value'
        ));

        return ($noWarning)
            ? $properties
            : ControlProperties::withWarning(
                $properties,
                $this->id . '-warning'
            );
    }

    public function __toString(): string
    {
        $warning         = self::warningMessage();
        $inputProperties = self::inputProperties($warning === '');

        $input = EmptyElement::input(...[
            ...$inputProperties,
            'type email',
            'id ' . $this->id,
            'name ' . $this->name,
            'value ' . $this->value,
            'autocapitalize off',
            'autocorrect off'
        ]);

        return (string) Element::div(
            Element::label($this->label)->props(...[
                ...$this->labelProperties,
                'for ' . $this->id
            ]),
            $input,
            ...[...$this->content, $warning]
        )->props(...$this->containerProperties);
    }
}
