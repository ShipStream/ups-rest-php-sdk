<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropOffFacilitiesDistance implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Distance from origin address. Distance based on distance UOM in request.
     * 
     * Numeric value up to 200 and .2 decimal positions. Distance will be retuned for drop off location search by proximity order.
     *
     * @var string
     */
    public string $value;
    /**
     * Unit Of Measure.
     * Example: MI or KM
     *
     * @var string
     */
    public string $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Distance from origin address. Distance based on distance UOM in request.
     *
     * Numeric value up to 200 and .2 decimal positions. Distance will be retuned for drop off location search by proximity order.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Distance from origin address. Distance based on distance UOM in request.
     *
     * Numeric value up to 200 and .2 decimal positions. Distance will be retuned for drop off location search by proximity order.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
    /**
     * Unit Of Measure.
     * Example: MI or KM
     *
     * @return string
     */
    public function getUnitOfMeasurement(): string
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Unit Of Measure.
     * Example: MI or KM
     *
     * @param string $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(string $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}