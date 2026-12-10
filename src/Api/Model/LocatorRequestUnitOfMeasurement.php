<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorRequestUnitOfMeasurement implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid values are:
     * 
     * - MI-Miles
     * - KM-Kilometers
     * 
     *
     * @var string
     */
    public string $code;
    public function definedProperties(): array
    {
        return ['code' => 'Code'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid values are:
     *
     * - MI-Miles
     * - KM-Kilometers
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Valid values are:
     *
     * - MI-Miles
     * - KM-Kilometers
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
}