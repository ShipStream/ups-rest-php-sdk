<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetPoliticalDivision1ListRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Common element for all services
     *
     * @var PickupGetPoliticalDivision1ListRequestRequest
     */
    public PickupGetPoliticalDivision1ListRequestRequest $request;
    /**
     * Specifies the country for which the list of Political Division 1 will be returned if available.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'countryCode' => 'CountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Common element for all services
     *
     * @return PickupGetPoliticalDivision1ListRequestRequest
     */
    public function getRequest(): PickupGetPoliticalDivision1ListRequestRequest
    {
        return $this->request;
    }
    /**
     * Common element for all services
     *
     * @param PickupGetPoliticalDivision1ListRequestRequest $request
     *
     * @return self
     */
    public function setRequest(PickupGetPoliticalDivision1ListRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Specifies the country for which the list of Political Division 1 will be returned if available.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Specifies the country for which the list of Political Division 1 will be returned if available.
     *
     * @param string $countryCode
     *
     * @return self
     */
    public function setCountryCode(string $countryCode): self
    {
        $this->countryCode = $countryCode;
        return $this;
    }
}