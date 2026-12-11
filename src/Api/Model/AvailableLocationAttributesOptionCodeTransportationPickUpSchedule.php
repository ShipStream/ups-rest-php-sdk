<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AvailableLocationAttributesOptionCodeTransportationPickUpSchedule implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold information regarding pickup day of the week and details.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<AvailableLocationAttributesTransportationPickUpSchedulePickUp>
     */
    public array $pickUp;
    public function definedProperties(): array
    {
        return ['pickUp' => 'PickUp'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold information regarding pickup day of the week and details.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<AvailableLocationAttributesTransportationPickUpSchedulePickUp>
     */
    public function getPickUp(): array
    {
        return $this->pickUp;
    }
    /**
     * Container to hold information regarding pickup day of the week and details.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<AvailableLocationAttributesTransportationPickUpSchedulePickUp> $pickUp
     *
     * @return self
     */
    public function setPickUp(array $pickUp): self
    {
        $this->pickUp = $pickUp;
        return $this;
    }
}