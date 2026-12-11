<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocationSearchCriteriaAccessPointSearch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Public Access Point ID to use for UPS Access Point Search. Once this parameter is present , address or geocode search is ignored. It cannot be combined with AccountNumber search parameter.
     *
     * @var string
     */
    public string $publicAccessPointID;
    /**
     * Status of UPS Access Point. Valid values are:
     * 01-Active-available
     * 07-Active-unavailable.
     *
     * @var string
     */
    public string $accessPointStatus;
    /**
     * The account number to use for UPS Access Point Search in the country or territory. Used to locate a private network for the account. Once this parameter is present any access point address or geocode search is ignored. It cannot be combined with PublicAccessPointID search parameter.
     *
     * @var string
     */
    public string $accountNumber;
    /**
     * This contains elements to refine (include) UPS Access point address or geocode Search.
     *
     * @var AccessPointSearchIncludeCriteria
     */
    public AccessPointSearchIncludeCriteria $includeCriteria;
    /**
     * This contains elements to exclude from UPS Access Point address or geocode search.
     *
     * @var AccessPointSearchExcludeFromResult
     */
    public AccessPointSearchExcludeFromResult $excludeFromResult;
    /**
     * Presence of this tag represents that "AccessPointSearchByAddress" service is requested. The value of this tag is ignored.
     *
     * @var string
     */
    public string $exactMatchIndicator;
    /**
     * Presence of this tag represents that "AccessPointAvailability" service is requested. The value of this tag is ignored.
     *
     * @var string
     */
    public string $existIndicator;
    public function definedProperties(): array
    {
        return ['publicAccessPointID' => 'PublicAccessPointID', 'accessPointStatus' => 'AccessPointStatus', 'accountNumber' => 'AccountNumber', 'includeCriteria' => 'IncludeCriteria', 'excludeFromResult' => 'ExcludeFromResult', 'exactMatchIndicator' => 'ExactMatchIndicator', 'existIndicator' => 'ExistIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Public Access Point ID to use for UPS Access Point Search. Once this parameter is present , address or geocode search is ignored. It cannot be combined with AccountNumber search parameter.
     *
     * @return string
     */
    public function getPublicAccessPointID(): string
    {
        return $this->publicAccessPointID;
    }
    /**
     * The Public Access Point ID to use for UPS Access Point Search. Once this parameter is present , address or geocode search is ignored. It cannot be combined with AccountNumber search parameter.
     *
     * @param string $publicAccessPointID
     *
     * @return self
     */
    public function setPublicAccessPointID(string $publicAccessPointID): self
    {
        $this->publicAccessPointID = $publicAccessPointID;
        return $this;
    }
    /**
     * Status of UPS Access Point. Valid values are:
     * 01-Active-available
     * 07-Active-unavailable.
     *
     * @return string
     */
    public function getAccessPointStatus(): string
    {
        return $this->accessPointStatus;
    }
    /**
     * Status of UPS Access Point. Valid values are:
     * 01-Active-available
     * 07-Active-unavailable.
     *
     * @param string $accessPointStatus
     *
     * @return self
     */
    public function setAccessPointStatus(string $accessPointStatus): self
    {
        $this->accessPointStatus = $accessPointStatus;
        return $this;
    }
    /**
     * The account number to use for UPS Access Point Search in the country or territory. Used to locate a private network for the account. Once this parameter is present any access point address or geocode search is ignored. It cannot be combined with PublicAccessPointID search parameter.
     *
     * @return string
     */
    public function getAccountNumber(): string
    {
        return $this->accountNumber;
    }
    /**
     * The account number to use for UPS Access Point Search in the country or territory. Used to locate a private network for the account. Once this parameter is present any access point address or geocode search is ignored. It cannot be combined with PublicAccessPointID search parameter.
     *
     * @param string $accountNumber
     *
     * @return self
     */
    public function setAccountNumber(string $accountNumber): self
    {
        $this->accountNumber = $accountNumber;
        return $this;
    }
    /**
     * This contains elements to refine (include) UPS Access point address or geocode Search.
     *
     * @return AccessPointSearchIncludeCriteria
     */
    public function getIncludeCriteria(): AccessPointSearchIncludeCriteria
    {
        return $this->includeCriteria;
    }
    /**
     * This contains elements to refine (include) UPS Access point address or geocode Search.
     *
     * @param AccessPointSearchIncludeCriteria $includeCriteria
     *
     * @return self
     */
    public function setIncludeCriteria(AccessPointSearchIncludeCriteria $includeCriteria): self
    {
        $this->includeCriteria = $includeCriteria;
        return $this;
    }
    /**
     * This contains elements to exclude from UPS Access Point address or geocode search.
     *
     * @return AccessPointSearchExcludeFromResult
     */
    public function getExcludeFromResult(): AccessPointSearchExcludeFromResult
    {
        return $this->excludeFromResult;
    }
    /**
     * This contains elements to exclude from UPS Access Point address or geocode search.
     *
     * @param AccessPointSearchExcludeFromResult $excludeFromResult
     *
     * @return self
     */
    public function setExcludeFromResult(AccessPointSearchExcludeFromResult $excludeFromResult): self
    {
        $this->excludeFromResult = $excludeFromResult;
        return $this;
    }
    /**
     * Presence of this tag represents that "AccessPointSearchByAddress" service is requested. The value of this tag is ignored.
     *
     * @return string
     */
    public function getExactMatchIndicator(): string
    {
        return $this->exactMatchIndicator;
    }
    /**
     * Presence of this tag represents that "AccessPointSearchByAddress" service is requested. The value of this tag is ignored.
     *
     * @param string $exactMatchIndicator
     *
     * @return self
     */
    public function setExactMatchIndicator(string $exactMatchIndicator): self
    {
        $this->exactMatchIndicator = $exactMatchIndicator;
        return $this;
    }
    /**
     * Presence of this tag represents that "AccessPointAvailability" service is requested. The value of this tag is ignored.
     *
     * @return string
     */
    public function getExistIndicator(): string
    {
        return $this->existIndicator;
    }
    /**
     * Presence of this tag represents that "AccessPointAvailability" service is requested. The value of this tag is ignored.
     *
     * @param string $existIndicator
     *
     * @return self
     */
    public function setExistIndicator(string $existIndicator): self
    {
        $this->existIndicator = $existIndicator;
        return $this;
    }
}