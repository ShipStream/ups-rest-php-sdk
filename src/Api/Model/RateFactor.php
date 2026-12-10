<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateFactor implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains value pertaining to rate type code. For e.g. if discount rate is 25% then rate type code will have code type as DISCOUNT_RATE" and rate factor value will have 25"
     *
     * @var string
     */
    public string $value;
    /**
     * Unit of measurement container for factors related to Rate Types.
     *
     * @var FactorUnitOfMeasurement
     */
    public FactorUnitOfMeasurement $unitOfMeasurement;
    public function definedProperties(): array
    {
        return ['value' => 'Value', 'unitOfMeasurement' => 'UnitOfMeasurement'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains value pertaining to rate type code. For e.g. if discount rate is 25% then rate type code will have code type as DISCOUNT_RATE" and rate factor value will have 25"
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Contains value pertaining to rate type code. For e.g. if discount rate is 25% then rate type code will have code type as DISCOUNT_RATE" and rate factor value will have 25"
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
     * Unit of measurement container for factors related to Rate Types.
     *
     * @return FactorUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): FactorUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Unit of measurement container for factors related to Rate Types.
     *
     * @param FactorUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(FactorUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
}