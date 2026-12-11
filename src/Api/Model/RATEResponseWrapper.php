<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RATEResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Rate Response Container.
     *
     * @var RateResponse
     */
    public RateResponse $rateResponse;
    public function definedProperties(): array
    {
        return ['rateResponse' => 'RateResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Rate Response Container.
     *
     * @return RateResponse
     */
    public function getRateResponse(): RateResponse
    {
        return $this->rateResponse;
    }
    /**
     * Rate Response Container.
     *
     * @param RateResponse $rateResponse
     *
     * @return self
     */
    public function setRateResponse(RateResponse $rateResponse): self
    {
        $this->rateResponse = $rateResponse;
        return $this;
    }
}