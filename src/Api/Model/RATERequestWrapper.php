<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RATERequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Rate Request container.
     *
     * @var RateRequest
     */
    public RateRequest $rateRequest;
    public function definedProperties(): array
    {
        return ['rateRequest' => 'RateRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Rate Request container.
     *
     * @return RateRequest
     */
    public function getRateRequest(): RateRequest
    {
        return $this->rateRequest;
    }
    /**
     * Rate Request container.
     *
     * @param RateRequest $rateRequest
     *
     * @return self
     */
    public function setRateRequest(RateRequest $rateRequest): self
    {
        $this->rateRequest = $rateRequest;
        return $this;
    }
}