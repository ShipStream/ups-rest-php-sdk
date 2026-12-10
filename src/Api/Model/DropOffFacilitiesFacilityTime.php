<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropOffFacilitiesFacilityTime implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<FacilityTimeDayOfWeek>
     */
    public array $dayOfWeek;
    public function definedProperties(): array
    {
        return ['dayOfWeek' => 'DayOfWeek'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<FacilityTimeDayOfWeek>
     */
    public function getDayOfWeek(): array
    {
        return $this->dayOfWeek;
    }
    /**
     * @param list<FacilityTimeDayOfWeek> $dayOfWeek
     *
     * @return self
     */
    public function setDayOfWeek(array $dayOfWeek): self
    {
        $this->dayOfWeek = $dayOfWeek;
        return $this;
    }
}