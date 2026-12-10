<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class EstimatedArrivalPickup implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The date UPS picks up the package from the origin. Format: YYYYMMDD. In the event the Pickup date differs from the Ship On Date, provided in the request, a warning message will be returned.
     *
     * @var string
     */
    public string $date;
    /**
     * The time UPS will pick up the shipment. Military Time Format HHMMSS or HHMM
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
     * The date UPS picks up the package from the origin. Format: YYYYMMDD. In the event the Pickup date differs from the Ship On Date, provided in the request, a warning message will be returned.
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * The date UPS picks up the package from the origin. Format: YYYYMMDD. In the event the Pickup date differs from the Ship On Date, provided in the request, a warning message will be returned.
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
     * The time UPS will pick up the shipment. Military Time Format HHMMSS or HHMM
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * The time UPS will pick up the shipment. Military Time Format HHMMSS or HHMM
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