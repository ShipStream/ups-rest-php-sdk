<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DistanceUnitOfMeasurement implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The distance unit of measurement code. The unit of measurement used in the search request is returned.
     * 
     * Valid values: MI-Miles or KM-Kilometers
     *
     * @var string
     */
    public string $code;
    /**
     * May return the description of the unit of measure specified in the request.
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The distance unit of measurement code. The unit of measurement used in the search request is returned.
     *
     * Valid values: MI-Miles or KM-Kilometers
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The distance unit of measurement code. The unit of measurement used in the search request is returned.
     *
     * Valid values: MI-Miles or KM-Kilometers
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * May return the description of the unit of measure specified in the request.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * May return the description of the unit of measure specified in the request.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
}