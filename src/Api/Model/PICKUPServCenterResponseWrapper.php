<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PICKUPServCenterResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Returns service center location information for Origin UPS Facilities and Destination Facilities
     *
     * @var PickupGetServiceCenterFacilitiesResponse
     */
    public PickupGetServiceCenterFacilitiesResponse $pickupGetServiceCenterFacilitiesResponse;
    public function definedProperties(): array
    {
        return ['pickupGetServiceCenterFacilitiesResponse' => 'PickupGetServiceCenterFacilitiesResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Returns service center location information for Origin UPS Facilities and Destination Facilities
     *
     * @return PickupGetServiceCenterFacilitiesResponse
     */
    public function getPickupGetServiceCenterFacilitiesResponse(): PickupGetServiceCenterFacilitiesResponse
    {
        return $this->pickupGetServiceCenterFacilitiesResponse;
    }
    /**
     * Returns service center location information for Origin UPS Facilities and Destination Facilities
     *
     * @param PickupGetServiceCenterFacilitiesResponse $pickupGetServiceCenterFacilitiesResponse
     *
     * @return self
     */
    public function setPickupGetServiceCenterFacilitiesResponse(PickupGetServiceCenterFacilitiesResponse $pickupGetServiceCenterFacilitiesResponse): self
    {
        $this->pickupGetServiceCenterFacilitiesResponse = $pickupGetServiceCenterFacilitiesResponse;
        return $this;
    }
}