<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetServiceCenterFacilitiesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for response.
     *
     * @var PickupGetServiceCenterFacilitiesResponseResponse
     */
    public PickupGetServiceCenterFacilitiesResponseResponse $response;
    /**
     * Locations of the nearest Service Center for Dropoff and Pickup
     *
     * @var PickupGetServiceCenterFacilitiesResponseServiceCenterLocation
     */
    public PickupGetServiceCenterFacilitiesResponseServiceCenterLocation $serviceCenterLocation;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'serviceCenterLocation' => 'ServiceCenterLocation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for response.
     *
     * @return PickupGetServiceCenterFacilitiesResponseResponse
     */
    public function getResponse(): PickupGetServiceCenterFacilitiesResponseResponse
    {
        return $this->response;
    }
    /**
     * Container for response.
     *
     * @param PickupGetServiceCenterFacilitiesResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PickupGetServiceCenterFacilitiesResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Locations of the nearest Service Center for Dropoff and Pickup
     *
     * @return PickupGetServiceCenterFacilitiesResponseServiceCenterLocation
     */
    public function getServiceCenterLocation(): PickupGetServiceCenterFacilitiesResponseServiceCenterLocation
    {
        return $this->serviceCenterLocation;
    }
    /**
     * Locations of the nearest Service Center for Dropoff and Pickup
     *
     * @param PickupGetServiceCenterFacilitiesResponseServiceCenterLocation $serviceCenterLocation
     *
     * @return self
     */
    public function setServiceCenterLocation(PickupGetServiceCenterFacilitiesResponseServiceCenterLocation $serviceCenterLocation): self
    {
        $this->serviceCenterLocation = $serviceCenterLocation;
        return $this;
    }
}