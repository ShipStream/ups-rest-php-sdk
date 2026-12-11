<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorRequestServiceGeoUnit implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Service Code. Required if ServiceGeoUnit Container present.
     * Valid value is '096' .
     *
     * @var string
     */
    public string $serviceCode;
    /**
     * GeoPoliticalUnit. Required if ServiceGeoUnit container present.
     * Valid value is '002' .
     *
     * @var string
     */
    public string $geoPoliticalUnit;
    public function definedProperties(): array
    {
        return ['serviceCode' => 'ServiceCode', 'geoPoliticalUnit' => 'GeoPoliticalUnit'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Service Code. Required if ServiceGeoUnit Container present.
     * Valid value is '096' .
     *
     * @return string
     */
    public function getServiceCode(): string
    {
        return $this->serviceCode;
    }
    /**
     * Service Code. Required if ServiceGeoUnit Container present.
     * Valid value is '096' .
     *
     * @param string $serviceCode
     *
     * @return self
     */
    public function setServiceCode(string $serviceCode): self
    {
        $this->serviceCode = $serviceCode;
        return $this;
    }
    /**
     * GeoPoliticalUnit. Required if ServiceGeoUnit container present.
     * Valid value is '002' .
     *
     * @return string
     */
    public function getGeoPoliticalUnit(): string
    {
        return $this->geoPoliticalUnit;
    }
    /**
     * GeoPoliticalUnit. Required if ServiceGeoUnit container present.
     * Valid value is '002' .
     *
     * @param string $geoPoliticalUnit
     *
     * @return self
     */
    public function setGeoPoliticalUnit(string $geoPoliticalUnit): self
    {
        $this->geoPoliticalUnit = $geoPoliticalUnit;
        return $this;
    }
}