<?php
declare(strict_types=1);
/**
 * Pop PHP Framework (https://www.popphp.org/)
 *
 * @link       https://github.com/popphp/popphp-framework
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 */

/**
 * @namespace
 */
namespace Pop\Form\Element\Input;

use Pop\Form\Element;

/**
 * Form radio element class
 *
 * @category   Pop
 * @package    Pop\Form
 * @author     Nick Sagona, III <nick@popphp.org>
 * @copyright  Copyright (c) 2009-2026 Nick Sagona, III
 * @license    https://www.popphp.org/license     New BSD License
 * @version    5.0.0
 */

class Radio extends Element\Input
{
    /**
     * Constructor
     *
     * Instantiate the text input form element
     *
     * @param  string  $name
     * @param  ?string $value
     * @param  ?string $indent
     */
    public function __construct(string $name, ?string $value = null, ?string $indent = null)
    {
        parent::__construct($name, 'radio', $value, $indent);
    }

    /**
     * Set the value of the form input element object
     *
     * @param  mixed $value
     * @return Radio
     */
    public function setValue(mixed $value = null): Radio
    {
        if ($value == $this->getAttribute('value')) {
            $this->check();
        } else {
            $this->uncheck();
        }
        return $this;
    }

    /**
     * Reset the value of the form element
     *
     * @return Radio
     */
    public function resetValue(): Radio
    {
        $this->uncheck();
        return $this;
    }

    /**
     * Get the value of the form element
     *
     * Returns the value only when the radio is checked, as an unchecked radio submits nothing.
     * Use getAttribute('value') for the configured value regardless of checked state.
     *
     * @return ?string
     */
    public function getValue(): ?string
    {
        return ($this->isChecked()) ? $this->getAttribute('value') : null;
    }

    /**
     * Set the checkbox to checked
     *
     * @return Radio
     */
    public function check(): Radio
    {
        $this->setAttribute('checked', 'checked');
        return $this;
    }

    /**
     * Set the checkbox to checked
     *
     * @return Radio
     */
    public function uncheck(): Radio
    {
        $this->removeAttribute('checked');
        return $this;
    }

    /**
     * Determine if the radio value is checked
     *
     * @return bool
     */
    public function isChecked(): bool
    {
        return ($this->getAttribute('checked') == 'checked');
    }

}
