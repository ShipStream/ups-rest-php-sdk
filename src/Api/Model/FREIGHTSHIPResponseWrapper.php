<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTSHIPResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Ship Response Container.
     *
     * @var FreightShipResponse
     */
    public FreightShipResponse $freightShipResponse;
    public function definedProperties(): array
    {
        return ['freightShipResponse' => 'FreightShipResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Ship Response Container.
     *
     * @return FreightShipResponse
     */
    public function getFreightShipResponse(): FreightShipResponse
    {
        return $this->freightShipResponse;
    }
    /**
     * Freight Ship Response Container.
     *
     * @param FreightShipResponse $freightShipResponse
     *
     * @return self
     */
    public function setFreightShipResponse(FreightShipResponse $freightShipResponse): self
    {
        $this->freightShipResponse = $freightShipResponse;
        return $this;
    }
}