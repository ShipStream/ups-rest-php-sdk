<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsBillableShipmentWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UnitOfMeasurement Container.
     *
     * @var BillableShipmentWeightUnitOfMeasurement
     */
    public BillableShipmentWeightUnitOfMeasurement $unitOfMeasurement;
    /**
     * The value for the billable weight associated with the shipment.
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'UnitOfMeasurement', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @return BillableShipmentWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): BillableShipmentWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @param BillableShipmentWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(BillableShipmentWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * The value for the billable weight associated with the shipment.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The value for the billable weight associated with the shipment.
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
}