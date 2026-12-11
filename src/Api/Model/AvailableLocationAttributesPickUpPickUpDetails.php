<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AvailableLocationAttributesPickUpPickUpDetails implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Time of pickup in military format (HHMM) e.g. 0930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @var string
     */
    public string $pickUpTime;
    /**
     * Indicates whether or not there is a pickup time for the specified day of the week. Valid values:
     * - True-there is a pickup time
     * - False-there is not a pickup time.
     * 
     *
     * @var string
     */
    public string $noPickUpIndicator;
    public function definedProperties(): array
    {
        return ['pickUpTime' => 'PickUpTime', 'noPickUpIndicator' => 'NoPickUpIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Time of pickup in military format (HHMM) e.g. 0930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @return string
     */
    public function getPickUpTime(): string
    {
        return $this->pickUpTime;
    }
    /**
     * Time of pickup in military format (HHMM) e.g. 0930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @param string $pickUpTime
     *
     * @return self
     */
    public function setPickUpTime(string $pickUpTime): self
    {
        $this->pickUpTime = $pickUpTime;
        return $this;
    }
    /**
     * Indicates whether or not there is a pickup time for the specified day of the week. Valid values:
     * - True-there is a pickup time
     * - False-there is not a pickup time.
     *
     * @return string
     */
    public function getNoPickUpIndicator(): string
    {
        return $this->noPickUpIndicator;
    }
    /**
     * Indicates whether or not there is a pickup time for the specified day of the week. Valid values:
     * - True-there is a pickup time
     * - False-there is not a pickup time.
     *
     * @param string $noPickUpIndicator
     *
     * @return self
     */
    public function setNoPickUpIndicator(string $noPickUpIndicator): self
    {
        $this->noPickUpIndicator = $noPickUpIndicator;
        return $this;
    }
}