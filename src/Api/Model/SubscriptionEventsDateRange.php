<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubscriptionEventsDateRange implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Beginning date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @var string
     */
    public string $beginDate;
    /**
     * Ending date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @var string
     */
    public string $endDate;
    public function definedProperties(): array
    {
        return ['beginDate' => 'BeginDate', 'endDate' => 'EndDate'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Beginning date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @return string
     */
    public function getBeginDate(): string
    {
        return $this->beginDate;
    }
    /**
     * Beginning date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @param string $beginDate
     *
     * @return self
     */
    public function setBeginDate(string $beginDate): self
    {
        $this->beginDate = $beginDate;
        return $this;
    }
    /**
     * Ending date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @return string
     */
    public function getEndDate(): string
    {
        return $this->endDate;
    }
    /**
     * Ending date time of subscription requested by user.
     * Format: MM-DD-YYYY-HH-MM
     *
     * @param string $endDate
     *
     * @return self
     */
    public function setEndDate(string $endDate): self
    {
        $this->endDate = $endDate;
        return $this;
    }
}