<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationOperatingHours implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * StandardHours Container.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<OperatingHoursStandardHours>
     */
    public array $standardHours;
    public function definedProperties(): array
    {
        return ['standardHours' => 'StandardHours'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * StandardHours Container.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<OperatingHoursStandardHours>
     */
    public function getStandardHours(): array
    {
        return $this->standardHours;
    }
    /**
     * StandardHours Container.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<OperatingHoursStandardHours> $standardHours
     *
     * @return self
     */
    public function setStandardHours(array $standardHours): self
    {
        $this->standardHours = $standardHours;
        return $this;
    }
}