<?php

namespace Plain\Contact;

/**
 * @package   Plain Contact
 * @author    Roman Gsponer <kirby@plain-solutions.net>
 * @link      https://github.com/plain-solutions-gmbh/
 * @copyright Roman Gsponer
 * @license   MIT
 */

use Kirby\Cms\ModelWithContent;
use Kirby\Form\Field\StructureField;
use Kirby\Form\Fields;
use Kirby\Reflection\Attributes\Prop;
use Kirby\Toolkit\I18n;

class ContactField extends StructureField
{
    /**
     * The contact types to choose from (all types from `plain.contact.types` if empty)
     */
    #[Prop(export: false)]
    protected array|null $options = null;

    /**
     * Stores the option data (label, icon, output…) with each entry
     */
    #[Prop(export: false)]
    protected bool $saveOptions = true;

    public function __construct(
        ModelWithContent|null $model = null,
        Fields|null $siblings = null,
        mixed ...$args
    ) {
        parent::__construct($model, $siblings, ...$args);

        // every entry needs a type and a value
        $this->fields = $this->fields + [
            'type' => [
                'type'     => 'text',
                'required' => true,
            ],
            'value' => [
                'type'     => 'text',
                'required' => true
            ]
        ];
    }

    public function empty(): string|null
    {
        $empty = parent::empty() ?? 'field.structure.empty';
        return I18n::translate($empty, $empty);
    }

    public function optionsObj(): Options
    {
        return Options::factory($this->options);
    }

    public function props(): array
    {
        return [
            ...parent::props(),
            'options' => $this->optionsObj()->toArray()
        ];
    }

    public function toStoredValue(): array
    {
        $data = parent::toStoredValue();

        if ($this->saveOptions === false) {
            return $data;
        }

        $options = $this->optionsObj();

        foreach ($data as $index => $row) {
            $data[$index]['options'] = $options->get($row['type'] ?? '');
        }

        return $data;
    }
}
