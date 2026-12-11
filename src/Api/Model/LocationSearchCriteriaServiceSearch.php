<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocationSearchCriteriaServiceSearch implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Scheduled Local Drop-off Time. Format: HHMM
     *
     * @var string
     */
    public string $time;
    /**
     * @var list<ServiceSearchServiceCode>
     */
    public array $serviceCode;
    /**
     * @var list<ServiceSearchServiceOptionCode>
     */
    public array $serviceOptionCode;
    public function definedProperties(): array
    {
        return ['time' => 'Time', 'serviceCode' => 'ServiceCode', 'serviceOptionCode' => 'ServiceOptionCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Scheduled Local Drop-off Time. Format: HHMM
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * Scheduled Local Drop-off Time. Format: HHMM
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
    /**
     * @return list<ServiceSearchServiceCode>
     */
    public function getServiceCode(): array
    {
        return $this->serviceCode;
    }
    /**
     * @param list<ServiceSearchServiceCode> $serviceCode
     *
     * @return self
     */
    public function setServiceCode(array $serviceCode): self
    {
        $this->serviceCode = $serviceCode;
        return $this;
    }
    /**
     * @return list<ServiceSearchServiceOptionCode>
     */
    public function getServiceOptionCode(): array
    {
        return $this->serviceOptionCode;
    }
    /**
     * @param list<ServiceSearchServiceOptionCode> $serviceOptionCode
     *
     * @return self
     */
    public function setServiceOptionCode(array $serviceOptionCode): self
    {
        $this->serviceOptionCode = $serviceOptionCode;
        return $this;
    }
}