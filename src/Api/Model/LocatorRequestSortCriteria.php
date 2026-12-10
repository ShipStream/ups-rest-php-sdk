<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorRequestSortCriteria implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * For different sort type. Valid values:
     * 01-Closest Location
     * 02-Deadline for Drop-off by Air/Express
     * 03-Deadline for Drop-off by Ground/Standard
     * 04-Latest Close Time
     * 05-Earliest Open Time.
     *
     * @var string
     */
    public string $sortType;
    public function definedProperties(): array
    {
        return ['sortType' => 'SortType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * For different sort type. Valid values:
     * 01-Closest Location
     * 02-Deadline for Drop-off by Air/Express
     * 03-Deadline for Drop-off by Ground/Standard
     * 04-Latest Close Time
     * 05-Earliest Open Time.
     *
     * @return string
     */
    public function getSortType(): string
    {
        return $this->sortType;
    }
    /**
     * For different sort type. Valid values:
     * 01-Closest Location
     * 02-Deadline for Drop-off by Air/Express
     * 03-Deadline for Drop-off by Ground/Standard
     * 04-Latest Close Time
     * 05-Earliest Open Time.
     *
     * @param string $sortType
     *
     * @return self
     */
    public function setSortType(string $sortType): self
    {
        $this->sortType = $sortType;
        return $this;
    }
}