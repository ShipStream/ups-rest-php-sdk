<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentShipmentTotalWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UnitOfMeasurement Container.
     *
     * @var ShipmentTotalWeightUnitOfMeasurement
     */
    public ShipmentTotalWeightUnitOfMeasurement $unitOfMeasurement;
    /**
     * Non-zero total weight of all packages in the shipment.
     *
     * @var string
     */
    public string $weight;
    public function definedProperties(): array
    {
        return ['unitOfMeasurement' => 'UnitOfMeasurement', 'weight' => 'Weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @return ShipmentTotalWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): ShipmentTotalWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * UnitOfMeasurement Container.
     *
     * @param ShipmentTotalWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(ShipmentTotalWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * Non-zero total weight of all packages in the shipment.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * Non-zero total weight of all packages in the shipment.
     *
     * @param string $weight
     *
     * @return self
     */
    public function setWeight(string $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}