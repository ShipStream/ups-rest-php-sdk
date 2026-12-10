<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class EstimatedArrivalArrival implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Scheduled Local Delivery Date. Format: YYYYMMDD
     *
     * @var string
     */
    public string $date;
    /**
     * The time UPS will pick up the shipment. This is commit Time. Military Time Format HHMMSS or HHMM
     *
     * @var string
     */
    public string $time;
    public function definedProperties(): array
    {
        return ['date' => 'Date', 'time' => 'Time'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Scheduled Local Delivery Date. Format: YYYYMMDD
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * Scheduled Local Delivery Date. Format: YYYYMMDD
     *
     * @param string $date
     *
     * @return self
     */
    public function setDate(string $date): self
    {
        $this->date = $date;
        return $this;
    }
    /**
     * The time UPS will pick up the shipment. This is commit Time. Military Time Format HHMMSS or HHMM
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * The time UPS will pick up the shipment. This is commit Time. Military Time Format HHMMSS or HHMM
     *
     * @param string $time
     *
     * @return self
     */
    public function setTime(string $time): self
    {
        $this->time = $time;
        return $this;
    }
}