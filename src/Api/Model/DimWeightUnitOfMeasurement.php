<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DimWeightUnitOfMeasurement implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code representing the unit of measure associated with the package weight.
     * 
     * Valid values:
     * - LBS = Pounds (default)
     * - KGS = Kilograms
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Text description of the code representing the unit of measure associated with the package weight.  Length and value are not validated.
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
     * Code representing the unit of measure associated with the package weight.
     *
     * Valid values:
     * - LBS = Pounds (default)
     * - KGS = Kilograms
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code representing the unit of measure associated with the package weight.
     *
     * Valid values:
     * - LBS = Pounds (default)
     * - KGS = Kilograms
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
     * Text description of the code representing the unit of measure associated with the package weight.  Length and value are not validated.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Text description of the code representing the unit of measure associated with the package weight.  Length and value are not validated.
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