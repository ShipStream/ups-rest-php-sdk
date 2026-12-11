<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TrackingCandidatePickupDateRange implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The beginning of the date range for the candidate. Format: YYYYMMDD  Service is only supported for 30 days
     *
     * @var string
     */
    public string $beginDate;
    /**
     * The end of the date range for the candidate. Format: YYYYMMDD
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
     * The beginning of the date range for the candidate. Format: YYYYMMDD  Service is only supported for 30 days
     *
     * @return string
     */
    public function getBeginDate(): string
    {
        return $this->beginDate;
    }
    /**
     * The beginning of the date range for the candidate. Format: YYYYMMDD  Service is only supported for 30 days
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
     * The end of the date range for the candidate. Format: YYYYMMDD
     *
     * @return string
     */
    public function getEndDate(): string
    {
        return $this->endDate;
    }
    /**
     * The end of the date range for the candidate. Format: YYYYMMDD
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