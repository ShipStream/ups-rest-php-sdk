<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FREIGHTRATEResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Rate Response Container.
     *
     * @var FreightRateResponse
     */
    public FreightRateResponse $freightRateResponse;
    public function definedProperties(): array
    {
        return ['freightRateResponse' => 'FreightRateResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Rate Response Container.
     *
     * @return FreightRateResponse
     */
    public function getFreightRateResponse(): FreightRateResponse
    {
        return $this->freightRateResponse;
    }
    /**
     * Freight Rate Response Container.
     *
     * @param FreightRateResponse $freightRateResponse
     *
     * @return self
     */
    public function setFreightRateResponse(FreightRateResponse $freightRateResponse): self
    {
        $this->freightRateResponse = $freightRateResponse;
        return $this;
    }
}