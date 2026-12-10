<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationSortCode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Holds the value of the hub sort code or airport code
     *
     * @var string
     */
    public string $hubSortCode;
    /**
     * Holds the value of the facility location code.
     *
     * @var string
     */
    public string $freightSortFacilityCode;
    public function definedProperties(): array
    {
        return ['hubSortCode' => 'HubSortCode', 'freightSortFacilityCode' => 'FreightSortFacilityCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Holds the value of the hub sort code or airport code
     *
     * @return string
     */
    public function getHubSortCode(): string
    {
        return $this->hubSortCode;
    }
    /**
     * Holds the value of the hub sort code or airport code
     *
     * @param string $hubSortCode
     *
     * @return self
     */
    public function setHubSortCode(string $hubSortCode): self
    {
        $this->hubSortCode = $hubSortCode;
        return $this;
    }
    /**
     * Holds the value of the facility location code.
     *
     * @return string
     */
    public function getFreightSortFacilityCode(): string
    {
        return $this->freightSortFacilityCode;
    }
    /**
     * Holds the value of the facility location code.
     *
     * @param string $freightSortFacilityCode
     *
     * @return self
     */
    public function setFreightSortFacilityCode(string $freightSortFacilityCode): self
    {
        $this->freightSortFacilityCode = $freightSortFacilityCode;
        return $this;
    }
}