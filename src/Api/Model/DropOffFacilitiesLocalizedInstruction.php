<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropOffFacilitiesLocalizedInstruction implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Locale. Example: en_US
     *
     * @var string
     */
    public string $locale;
    /**
     * Last 50ft instructions that relates to an available facility and depend on the locale passing in request.
     * Last 50 feet instruction in the language asked in request or the English for that country.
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
     * Locale. Example: en_US
     *
     * @return string
     */
    public function getLocale(): string
    {
        return $this->locale;
    }
    /**
     * Locale. Example: en_US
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
     * Last 50ft instructions that relates to an available facility and depend on the locale passing in request.
     * Last 50 feet instruction in the language asked in request or the English for that country.
     *
     * @return string
     */
    public function getLast50ftInstruction(): string
    {
        return $this->last50ftInstruction;
    }
    /**
     * Last 50ft instructions that relates to an available facility and depend on the locale passing in request.
     * Last 50 feet instruction in the language asked in request or the English for that country.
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