<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPPolDivRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is for client to get a list of valid Political Division 1s/State field for a specific country or territory
     *
     * @var PickupGetPoliticalDivision1ListRequest
     */
    public PickupGetPoliticalDivision1ListRequest $pickupGetPoliticalDivision1ListRequest;
    public function definedProperties(): array
    {
        return ['pickupGetPoliticalDivision1ListRequest' => 'PickupGetPoliticalDivision1ListRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is for client to get a list of valid Political Division 1s/State field for a specific country or territory
     *
     * @return PickupGetPoliticalDivision1ListRequest
     */
    public function getPickupGetPoliticalDivision1ListRequest(): PickupGetPoliticalDivision1ListRequest
    {
        return $this->pickupGetPoliticalDivision1ListRequest;
    }
    /**
     * This request is for client to get a list of valid Political Division 1s/State field for a specific country or territory
     *
     * @param PickupGetPoliticalDivision1ListRequest $pickupGetPoliticalDivision1ListRequest
     *
     * @return self
     */
    public function setPickupGetPoliticalDivision1ListRequest(PickupGetPoliticalDivision1ListRequest $pickupGetPoliticalDivision1ListRequest): self
    {
        $this->pickupGetPoliticalDivision1ListRequest = $pickupGetPoliticalDivision1ListRequest;
        return $this;
    }
}