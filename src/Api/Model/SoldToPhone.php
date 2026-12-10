<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SoldToPhone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Sold To contacts phone number.
     *
     * @var string
     */
    public string $number;
    /**
     * Sold To contacts phone extension.
     *
     * @var string
     */
    public string $extension;
    public function definedProperties(): array
    {
        return ['number' => 'Number', 'extension' => 'Extension'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Sold To contacts phone number.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * Sold To contacts phone number.
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * Sold To contacts phone extension.
     *
     * @return string
     */
    public function getExtension(): string
    {
        return $this->extension;
    }
    /**
     * Sold To contacts phone extension.
     *
     * @param string $extension
     *
     * @return self
     */
    public function setExtension(string $extension): self
    {
        $this->extension = $extension;
        return $this;
    }
}