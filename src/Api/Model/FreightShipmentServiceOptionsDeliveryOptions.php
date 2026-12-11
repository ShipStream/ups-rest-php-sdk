<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipmentServiceOptionsDeliveryOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the tag CallBeforeDeliveryIndicator indicates that the shipment is going to be delivered after calling the consignee.
     *
     * @var string
     */
    public string $callBeforeDeliveryIndicator;
    /**
     * The presence of the tag HolidayDeliveryIndicator indicates that the shipment is going to be delivered on a holiday.
     *
     * @var string
     */
    public string $holidayDeliveryIndicator;
    /**
     * The presence of the tag InsideDeliveryIndicator indicates that the shipment requires an inside delivery.
     *
     * @var string
     */
    public string $insideDeliveryIndicator;
    /**
     * The presence of the tag ResidentialDeliveryIndicator indicates that the shipment requires a residential delivery.
     *
     * @var string
     */
    public string $residentialDeliveryIndicator;
    /**
     * The presence of the tag WeekendDeliveryIndicator indicates that the shipment is going to be delivered on a weekend.
     *
     * @var string
     */
    public string $weekendDeliveryIndicator;
    /**
     * The presence of the tag LiftGateRequiredIndicator indicates that the shipment requires a lift gate.
     *
     * @var string
     */
    public string $liftGateRequiredIndicator;
    /**
     * The presence of the tag LimitedAccessDeliveryIndicator indicates that there is limited access for delivery.
     *
     * @var string
     */
    public string $limitedAccessDeliveryIndicator;
    public function definedProperties(): array
    {
        return ['callBeforeDeliveryIndicator' => 'CallBeforeDeliveryIndicator', 'holidayDeliveryIndicator' => 'HolidayDeliveryIndicator', 'insideDeliveryIndicator' => 'InsideDeliveryIndicator', 'residentialDeliveryIndicator' => 'ResidentialDeliveryIndicator', 'weekendDeliveryIndicator' => 'WeekendDeliveryIndicator', 'liftGateRequiredIndicator' => 'LiftGateRequiredIndicator', 'limitedAccessDeliveryIndicator' => 'LimitedAccessDeliveryIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the tag CallBeforeDeliveryIndicator indicates that the shipment is going to be delivered after calling the consignee.
     *
     * @return string
     */
    public function getCallBeforeDeliveryIndicator(): string
    {
        return $this->callBeforeDeliveryIndicator;
    }
    /**
     * The presence of the tag CallBeforeDeliveryIndicator indicates that the shipment is going to be delivered after calling the consignee.
     *
     * @param string $callBeforeDeliveryIndicator
     *
     * @return self
     */
    public function setCallBeforeDeliveryIndicator(string $callBeforeDeliveryIndicator): self
    {
        $this->callBeforeDeliveryIndicator = $callBeforeDeliveryIndicator;
        return $this;
    }
    /**
     * The presence of the tag HolidayDeliveryIndicator indicates that the shipment is going to be delivered on a holiday.
     *
     * @return string
     */
    public function getHolidayDeliveryIndicator(): string
    {
        return $this->holidayDeliveryIndicator;
    }
    /**
     * The presence of the tag HolidayDeliveryIndicator indicates that the shipment is going to be delivered on a holiday.
     *
     * @param string $holidayDeliveryIndicator
     *
     * @return self
     */
    public function setHolidayDeliveryIndicator(string $holidayDeliveryIndicator): self
    {
        $this->holidayDeliveryIndicator = $holidayDeliveryIndicator;
        return $this;
    }
    /**
     * The presence of the tag InsideDeliveryIndicator indicates that the shipment requires an inside delivery.
     *
     * @return string
     */
    public function getInsideDeliveryIndicator(): string
    {
        return $this->insideDeliveryIndicator;
    }
    /**
     * The presence of the tag InsideDeliveryIndicator indicates that the shipment requires an inside delivery.
     *
     * @param string $insideDeliveryIndicator
     *
     * @return self
     */
    public function setInsideDeliveryIndicator(string $insideDeliveryIndicator): self
    {
        $this->insideDeliveryIndicator = $insideDeliveryIndicator;
        return $this;
    }
    /**
     * The presence of the tag ResidentialDeliveryIndicator indicates that the shipment requires a residential delivery.
     *
     * @return string
     */
    public function getResidentialDeliveryIndicator(): string
    {
        return $this->residentialDeliveryIndicator;
    }
    /**
     * The presence of the tag ResidentialDeliveryIndicator indicates that the shipment requires a residential delivery.
     *
     * @param string $residentialDeliveryIndicator
     *
     * @return self
     */
    public function setResidentialDeliveryIndicator(string $residentialDeliveryIndicator): self
    {
        $this->residentialDeliveryIndicator = $residentialDeliveryIndicator;
        return $this;
    }
    /**
     * The presence of the tag WeekendDeliveryIndicator indicates that the shipment is going to be delivered on a weekend.
     *
     * @return string
     */
    public function getWeekendDeliveryIndicator(): string
    {
        return $this->weekendDeliveryIndicator;
    }
    /**
     * The presence of the tag WeekendDeliveryIndicator indicates that the shipment is going to be delivered on a weekend.
     *
     * @param string $weekendDeliveryIndicator
     *
     * @return self
     */
    public function setWeekendDeliveryIndicator(string $weekendDeliveryIndicator): self
    {
        $this->weekendDeliveryIndicator = $weekendDeliveryIndicator;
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
     * The presence of the tag LimitedAccessDeliveryIndicator indicates that there is limited access for delivery.
     *
     * @return string
     */
    public function getLimitedAccessDeliveryIndicator(): string
    {
        return $this->limitedAccessDeliveryIndicator;
    }
    /**
     * The presence of the tag LimitedAccessDeliveryIndicator indicates that there is limited access for delivery.
     *
     * @param string $limitedAccessDeliveryIndicator
     *
     * @return self
     */
    public function setLimitedAccessDeliveryIndicator(string $limitedAccessDeliveryIndicator): self
    {
        $this->limitedAccessDeliveryIndicator = $limitedAccessDeliveryIndicator;
        return $this;
    }
}