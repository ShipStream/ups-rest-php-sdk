<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTRATERequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Rate Request Container.
     *
     * @var FreightRateRequest
     */
    public FreightRateRequest $freightRateRequest;
    public function definedProperties(): array
    {
        return ['freightRateRequest' => 'FreightRateRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Rate Request Container.
     *
     * @return FreightRateRequest
     */
    public function getFreightRateRequest(): FreightRateRequest
    {
        return $this->freightRateRequest;
    }
    /**
     * Freight Rate Request Container.
     *
     * @param FreightRateRequest $freightRateRequest
     *
     * @return self
     */
    public function setFreightRateRequest(FreightRateRequest $freightRateRequest): self
    {
        $this->freightRateRequest = $freightRateRequest;
        return $this;
    }
}