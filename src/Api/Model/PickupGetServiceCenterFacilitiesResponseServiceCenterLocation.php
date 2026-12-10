<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetServiceCenterFacilitiesResponseServiceCenterLocation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<ServiceCenterLocationDropOffFacilities>
     */
    public array $dropOffFacilities;
    /**
     * Returns information for Pickup Facilities. This includes name of facility, address, and business hours.
     *
     * @var ServiceCenterLocationPickupFacilities
     */
    public ServiceCenterLocationPickupFacilities $pickupFacilities;
    public function definedProperties(): array
    {
        return ['dropOffFacilities' => 'DropOffFacilities', 'pickupFacilities' => 'PickupFacilities'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<ServiceCenterLocationDropOffFacilities>
     */
    public function getDropOffFacilities(): array
    {
        return $this->dropOffFacilities;
    }
    /**
     * @param list<ServiceCenterLocationDropOffFacilities> $dropOffFacilities
     *
     * @return self
     */
    public function setDropOffFacilities(array $dropOffFacilities): self
    {
        $this->dropOffFacilities = $dropOffFacilities;
        return $this;
    }
    /**
     * Returns information for Pickup Facilities. This includes name of facility, address, and business hours.
     *
     * @return ServiceCenterLocationPickupFacilities
     */
    public function getPickupFacilities(): ServiceCenterLocationPickupFacilities
    {
        return $this->pickupFacilities;
    }
    /**
     * Returns information for Pickup Facilities. This includes name of facility, address, and business hours.
     *
     * @param ServiceCenterLocationPickupFacilities $pickupFacilities
     *
     * @return self
     */
    public function setPickupFacilities(ServiceCenterLocationPickupFacilities $pickupFacilities): self
    {
        $this->pickupFacilities = $pickupFacilities;
        return $this;
    }
}