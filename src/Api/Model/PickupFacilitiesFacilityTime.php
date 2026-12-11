<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupFacilitiesFacilityTime implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Facility Hours of Operation Container
     *
     * @var PickupFacilitiesFacilityTimeDayOfWeek
     */
    public PickupFacilitiesFacilityTimeDayOfWeek $dayOfWeek;
    public function definedProperties(): array
    {
        return ['dayOfWeek' => 'DayOfWeek'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Facility Hours of Operation Container
     *
     * @return PickupFacilitiesFacilityTimeDayOfWeek
     */
    public function getDayOfWeek(): PickupFacilitiesFacilityTimeDayOfWeek
    {
        return $this->dayOfWeek;
    }
    /**
     * Facility Hours of Operation Container
     *
     * @param PickupFacilitiesFacilityTimeDayOfWeek $dayOfWeek
     *
     * @return self
     */
    public function setDayOfWeek(PickupFacilitiesFacilityTimeDayOfWeek $dayOfWeek): self
    {
        $this->dayOfWeek = $dayOfWeek;
        return $this;
    }
}