<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocationSearchCriteriaOpenTimeCriteria implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Day Of week Code.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday
     *
     * @var string
     */
    public string $dayOfWeekCode;
    /**
     * From time. Time Format HHMM.
     *
     * @var string
     */
    public string $fromTime;
    /**
     * To Time. Time Format HHMM
     *
     * @var string
     */
    public string $toTime;
    public function definedProperties(): array
    {
        return ['dayOfWeekCode' => 'DayOfWeekCode', 'fromTime' => 'FromTime', 'toTime' => 'ToTime'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Day Of week Code.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday
     *
     * @return string
     */
    public function getDayOfWeekCode(): string
    {
        return $this->dayOfWeekCode;
    }
    /**
     * Day Of week Code.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday
     *
     * @param string $dayOfWeekCode
     *
     * @return self
     */
    public function setDayOfWeekCode(string $dayOfWeekCode): self
    {
        $this->dayOfWeekCode = $dayOfWeekCode;
        return $this;
    }
    /**
     * From time. Time Format HHMM.
     *
     * @return string
     */
    public function getFromTime(): string
    {
        return $this->fromTime;
    }
    /**
     * From time. Time Format HHMM.
     *
     * @param string $fromTime
     *
     * @return self
     */
    public function setFromTime(string $fromTime): self
    {
        $this->fromTime = $fromTime;
        return $this;
    }
    /**
     * To Time. Time Format HHMM
     *
     * @return string
     */
    public function getToTime(): string
    {
        return $this->toTime;
    }
    /**
     * To Time. Time Format HHMM
     *
     * @param string $toTime
     *
     * @return self
     */
    public function setToTime(string $toTime): self
    {
        $this->toTime = $toTime;
        return $this;
    }
}