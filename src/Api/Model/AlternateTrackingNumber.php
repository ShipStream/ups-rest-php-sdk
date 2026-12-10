<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AlternateTrackingNumber implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The alternate tracking number.
     *
     * @var string
     */
    public string $number;
    /**
     * The type of alternate number. Non-typed numbers are typically UPS tracking numbers.
     *
     * @var string
     */
    public string $type;
    public function definedProperties(): array
    {
        return ['number' => 'number', 'type' => 'type'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The alternate tracking number.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * The alternate tracking number.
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
     * The type of alternate number. Non-typed numbers are typically UPS tracking numbers.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The type of alternate number. Non-typed numbers are typically UPS tracking numbers.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}