<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationLocalizedInstruction implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Locale
     *
     * @var string
     */
    public string $locale;
    /**
     * Holds the additional instructions. Text will be displayed in English or the locale given in the request. The max length of the additional instruction text is 750 characters.
     *
     * @var string
     */
    public string $last50ftInstruction;
    public function definedProperties(): array
    {
        return ['locale' => 'Locale', 'last50ftInstruction' => 'Last50ftInstruction'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Locale
     *
     * @return string
     */
    public function getLocale(): string
    {
        return $this->locale;
    }
    /**
     * Locale
     *
     * @param string $locale
     *
     * @return self
     */
    public function setLocale(string $locale): self
    {
        $this->locale = $locale;
        return $this;
    }
    /**
     * Holds the additional instructions. Text will be displayed in English or the locale given in the request. The max length of the additional instruction text is 750 characters.
     *
     * @return string
     */
    public function getLast50ftInstruction(): string
    {
        return $this->last50ftInstruction;
    }
    /**
     * Holds the additional instructions. Text will be displayed in English or the locale given in the request. The max length of the additional instruction text is 750 characters.
     *
     * @param string $last50ftInstruction
     *
     * @return self
     */
    public function setLast50ftInstruction(string $last50ftInstruction): self
    {
        $this->last50ftInstruction = $last50ftInstruction;
        return $this;
    }
}