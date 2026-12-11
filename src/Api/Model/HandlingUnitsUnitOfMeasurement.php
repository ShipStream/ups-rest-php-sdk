<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class HandlingUnitsUnitOfMeasurement implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for UnitOfMeasurement for the line item dimension. Valid value is IN
     *
     * @var string
     */
    public string $code;
    /**
     * Description for UnitOfMeasurement for the line item dimension.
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
     * Code for UnitOfMeasurement for the line item dimension. Valid value is IN
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for UnitOfMeasurement for the line item dimension. Valid value is IN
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
     * Description for UnitOfMeasurement for the line item dimension.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description for UnitOfMeasurement for the line item dimension.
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