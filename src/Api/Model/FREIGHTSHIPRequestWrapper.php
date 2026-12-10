<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTSHIPRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var FreightShipRequest
     */
    public FreightShipRequest $freightShipRequest;
    public function definedProperties(): array
    {
        return ['freightShipRequest' => 'FreightShipRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return FreightShipRequest
     */
    public function getFreightShipRequest(): FreightShipRequest
    {
        return $this->freightShipRequest;
    }
    /**
     * @param FreightShipRequest $freightShipRequest
     *
     * @return self
     */
    public function setFreightShipRequest(FreightShipRequest $freightShipRequest): self
    {
        $this->freightShipRequest = $freightShipRequest;
        return $this;
    }
}