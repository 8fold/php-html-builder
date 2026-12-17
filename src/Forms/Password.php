<?php
declare(strict_types=1);

namespace Eightfold\HtmlBuilder\Forms;

use Stringable;
use Deprecated;

use Eightfold\HtmlBuilder\Element;
use Eightfold\HtmlBuilder\EmptyElement;
use Eightfold\HtmlBuilder\PropertyInterface;

use Eightfold\HtmlBuilder\Forms\PasswordAutocomplete;
use Eightfold\HtmlBuilder\Forms\ControlProperties;

final class Password implements Stringable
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
     * @var array<string|Stringable>
     */
    private array $content = [];

    private PasswordAutocomplete $autocomplete = PasswordAutocomplete::CurrentPassword;

    public static function create(
        string|Stringable $label,
        string|Stringable $name,
        string|PropertyInterface $warningMessage = ''
    ): self {
        return new self($label, $name, $warningMessage);
    }

    final private function __construct(
        private readonly string|Stringable $label,
        private readonly string|Stringable $name,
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
        return ($noWarning)
            ? $this->inputProperties
            : ControlProperties::withWarning(
                $this->inputProperties,
                $this->id . '-warning'
            );
    }

    public function forNewPassword(): self
    {
        $this->autocomplete = PasswordAutocomplete::NewPassword;
        return $this;
    }

    public function autocompleteOff(): self
    {
        $this->autocomplete = PasswordAutocomplete::Off;
        return $this;
    }

    public function autocompleteOn(): self
    {
        $this->autocomplete = PasswordAutocomplete::On;
        return $this;
    }

    public function __toString(): string
    {
        $warning         = self::warningMessage();
        $inputProperties = self::inputProperties($warning === '');

        $input = EmptyElement::input(...[
            ...$inputProperties,
            'type password',
            'id ' . $this->id,
            'name ' . $this->name,
            'autocomplete ' . $this->autocomplete->value,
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
