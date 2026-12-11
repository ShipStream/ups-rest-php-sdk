<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AlternateRatesResponseTimeInTransit implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Number of days in transit.
     *
     * @var string
     */
    public string $daysInTransit;
    public function definedProperties(): array
    {
        return ['daysInTransit' => 'DaysInTransit'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Number of days in transit.
     *
     * @return string
     */
    public function getDaysInTransit(): string
    {
        return $this->daysInTransit;
    }
    /**
     * Number of days in transit.
     *
     * @param string $daysInTransit
     *
     * @return self
     */
    public function setDaysInTransit(string $daysInTransit): self
    {
        $this->daysInTransit = $daysInTransit;
        return $this;
    }
}