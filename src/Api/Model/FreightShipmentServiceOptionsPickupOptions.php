<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipmentServiceOptionsPickupOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the tag HolidayPickupIndicator indicates that the shipment requires a holiday pickup.
     *
     * @var string
     */
    public string $holidayPickupIndicator;
    /**
     * The presence of the tag InsidePickupIndicator indicates that the shipment requires an inside pickup.
     *
     * @var string
     */
    public string $insidePickupIndicator;
    /**
     * The presence of the tag ResidentialPickupIndicator indicates that the shipment requires a residential pickup.
     *
     * @var string
     */
    public string $residentialPickupIndicator;
    /**
     * The presence of the tag WeekendPickupIndicator indicates that the shipment requires a weekend pickup.
     *
     * @var string
     */
    public string $weekendPickupIndicator;
    /**
     * The presence of the tag LiftGateRequiredIndicator indicates that the shipment requires a lift gate.
     *
     * @var string
     */
    public string $liftGateRequiredIndicator;
    /**
     * The presence of the tag LimitedAccessPickupIndicator indicates that there is limited access for pickups.
     *
     * @var string
     */
    public string $limitedAccessPickupIndicator;
    public function definedProperties(): array
    {
        return ['holidayPickupIndicator' => 'HolidayPickupIndicator', 'insidePickupIndicator' => 'InsidePickupIndicator', 'residentialPickupIndicator' => 'ResidentialPickupIndicator', 'weekendPickupIndicator' => 'WeekendPickupIndicator', 'liftGateRequiredIndicator' => 'LiftGateRequiredIndicator', 'limitedAccessPickupIndicator' => 'LimitedAccessPickupIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the tag HolidayPickupIndicator indicates that the shipment requires a holiday pickup.
     *
     * @return string
     */
    public function getHolidayPickupIndicator(): string
    {
        return $this->holidayPickupIndicator;
    }
    /**
     * The presence of the tag HolidayPickupIndicator indicates that the shipment requires a holiday pickup.
     *
     * @param string $holidayPickupIndicator
     *
     * @return self
     */
    public function setHolidayPickupIndicator(string $holidayPickupIndicator): self
    {
        $this->holidayPickupIndicator = $holidayPickupIndicator;
        return $this;
    }
    /**
     * The presence of the tag InsidePickupIndicator indicates that the shipment requires an inside pickup.
     *
     * @return string
     */
    public function getInsidePickupIndicator(): string
    {
        return $this->insidePickupIndicator;
    }
    /**
     * The presence of the tag InsidePickupIndicator indicates that the shipment requires an inside pickup.
     *
     * @param string $insidePickupIndicator
     *
     * @return self
     */
    public function setInsidePickupIndicator(string $insidePickupIndicator): self
    {
        $this->insidePickupIndicator = $insidePickupIndicator;
        return $this;
    }
    /**
     * The presence of the tag ResidentialPickupIndicator indicates that the shipment requires a residential pickup.
     *
     * @return string
     */
    public function getResidentialPickupIndicator(): string
    {
        return $this->residentialPickupIndicator;
    }
    /**
     * The presence of the tag ResidentialPickupIndicator indicates that the shipment requires a residential pickup.
     *
     * @param string $residentialPickupIndicator
     *
     * @return self
     */
    public function setResidentialPickupIndicator(string $residentialPickupIndicator): self
    {
        $this->residentialPickupIndicator = $residentialPickupIndicator;
        return $this;
    }
    /**
     * The presence of the tag WeekendPickupIndicator indicates that the shipment requires a weekend pickup.
     *
     * @return string
     */
    public function getWeekendPickupIndicator(): string
    {
        return $this->weekendPickupIndicator;
    }
    /**
     * The presence of the tag WeekendPickupIndicator indicates that the shipment requires a weekend pickup.
     *
     * @param string $weekendPickupIndicator
     *
     * @return self
     */
    public function setWeekendPickupIndicator(string $weekendPickupIndicator): self
    {
        $this->weekendPickupIndicator = $weekendPickupIndicator;
        return $this;
    }
    /**
     * The presence of the tag LiftGateRequiredIndicator indicates that the shipment requires a lift gate.
     *
     * @return string
     */
    public function getLiftGateRequiredIndicator(): string
    {
        return $this->liftGateRequiredIndicator;
    }
    /**
     * The presence of the tag LiftGateRequiredIndicator indicates that the shipment requires a lift gate.
     *
     * @param string $liftGateRequiredIndicator
     *
     * @return self
     */
    public function setLiftGateRequiredIndicator(string $liftGateRequiredIndicator): self
    {
        $this->liftGateRequiredIndicator = $liftGateRequiredIndicator;
        return $this;
    }
    /**
     * The presence of the tag LimitedAccessPickupIndicator indicates that there is limited access for pickups.
     *
     * @return string
     */
    public function getLimitedAccessPickupIndicator(): string
    {
        return $this->limitedAccessPickupIndicator;
    }
    /**
     * The presence of the tag LimitedAccessPickupIndicator indicates that there is limited access for pickups.
     *
     * @param string $limitedAccessPickupIndicator
     *
     * @return self
     */
    public function setLimitedAccessPickupIndicator(string $limitedAccessPickupIndicator): self
    {
        $this->limitedAccessPickupIndicator = $limitedAccessPickupIndicator;
        return $this;
    }
}