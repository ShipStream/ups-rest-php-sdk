<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestHandlingUnitWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Handling unit weight value for the shipment.
     *
     * @var string
     */
    public string $value;
    /**
     * Unit of Measurement container for the handling unit weight.
     *
     * @var HandlingUnitWeightUnitOfMeasurement
     */
    public HandlingUnitWeightUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Handling unit weight value for the shipment.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Handling unit weight value for the shipment.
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
     * Unit of Measurement container for the handling unit weight.
     *
     * @return HandlingUnitWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): HandlingUnitWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Unit of Measurement container for the handling unit weight.
     *
     * @param HandlingUnitWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(HandlingUnitWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}