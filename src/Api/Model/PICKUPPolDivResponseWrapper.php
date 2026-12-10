<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPPolDivResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The response for getting a list of valid Political Division 1 or State field in the specified country or territory.
     *
     * @var PickupGetPoliticalDivision1ListResponse
     */
    public PickupGetPoliticalDivision1ListResponse $pickupGetPoliticalDivision1ListResponse;
    public function definedProperties(): array
    {
        return ['pickupGetPoliticalDivision1ListResponse' => 'PickupGetPoliticalDivision1ListResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The response for getting a list of valid Political Division 1 or State field in the specified country or territory.
     *
     * @return PickupGetPoliticalDivision1ListResponse
     */
    public function getPickupGetPoliticalDivision1ListResponse(): PickupGetPoliticalDivision1ListResponse
    {
        return $this->pickupGetPoliticalDivision1ListResponse;
    }
    /**
     * The response for getting a list of valid Political Division 1 or State field in the specified country or territory.
     *
     * @param PickupGetPoliticalDivision1ListResponse $pickupGetPoliticalDivision1ListResponse
     *
     * @return self
     */
    public function setPickupGetPoliticalDivision1ListResponse(PickupGetPoliticalDivision1ListResponse $pickupGetPoliticalDivision1ListResponse): self
    {
        $this->pickupGetPoliticalDivision1ListResponse = $pickupGetPoliticalDivision1ListResponse;
        return $this;
    }
}