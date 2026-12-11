<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPServCenterRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This request is to retrieve UPS Facility location information including location address, phone number, SLIC, and hours of operation for pick-up and drop-off requests
     *
     * @var PickupGetServiceCenterFacilitiesRequest
     */
    public PickupGetServiceCenterFacilitiesRequest $pickupGetServiceCenterFacilitiesRequest;
    public function definedProperties(): array
    {
        return ['pickupGetServiceCenterFacilitiesRequest' => 'PickupGetServiceCenterFacilitiesRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This request is to retrieve UPS Facility location information including location address, phone number, SLIC, and hours of operation for pick-up and drop-off requests
     *
     * @return PickupGetServiceCenterFacilitiesRequest
     */
    public function getPickupGetServiceCenterFacilitiesRequest(): PickupGetServiceCenterFacilitiesRequest
    {
        return $this->pickupGetServiceCenterFacilitiesRequest;
    }
    /**
     * This request is to retrieve UPS Facility location information including location address, phone number, SLIC, and hours of operation for pick-up and drop-off requests
     *
     * @param PickupGetServiceCenterFacilitiesRequest $pickupGetServiceCenterFacilitiesRequest
     *
     * @return self
     */
    public function setPickupGetServiceCenterFacilitiesRequest(PickupGetServiceCenterFacilitiesRequest $pickupGetServiceCenterFacilitiesRequest): self
    {
        $this->pickupGetServiceCenterFacilitiesRequest = $pickupGetServiceCenterFacilitiesRequest;
        return $this;
    }
}