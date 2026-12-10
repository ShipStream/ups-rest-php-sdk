<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatedShipmentBillingWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Billing weight unit of measurement code. The unit of measurement used in Shipment request is returned.
     *
     * @var BillingWeightUnitOfMeasurement
     */
    public BillingWeightUnitOfMeasurement $unitOfMeasurement;
    /**
     * The value for the billable weight associated with the shipment.  When using a negotiated divisor different from the published UPS divisor (139 for inches and 5,000 for cm), the weight returned is based on the published divisor. Rates, however, are based on the negotiated divisor.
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
     * Billing weight unit of measurement code. The unit of measurement used in Shipment request is returned.
     *
     * @return BillingWeightUnitOfMeasurement
     */
    public function getUnitOfMeasurement(): BillingWeightUnitOfMeasurement
    {
        return $this->unitOfMeasurement;
    }
    /**
     * Billing weight unit of measurement code. The unit of measurement used in Shipment request is returned.
     *
     * @param BillingWeightUnitOfMeasurement $unitOfMeasurement
     *
     * @return self
     */
    public function setUnitOfMeasurement(BillingWeightUnitOfMeasurement $unitOfMeasurement): self
    {
        $this->unitOfMeasurement = $unitOfMeasurement;
        return $this;
    }
    /**
     * The value for the billable weight associated with the shipment.  When using a negotiated divisor different from the published UPS divisor (139 for inches and 5,000 for cm), the weight returned is based on the published divisor. Rates, however, are based on the negotiated divisor.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * The value for the billable weight associated with the shipment.  When using a negotiated divisor different from the published UPS divisor (139 for inches and 5,000 for cm), the weight returned is based on the published divisor. Rates, however, are based on the negotiated divisor.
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