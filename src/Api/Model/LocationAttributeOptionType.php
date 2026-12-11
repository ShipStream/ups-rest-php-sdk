<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocationAttributeOptionType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for Option type. Valid values:
     * - 01 - Location
     * - 02 - Retail Location
     * - 03 - Additional Services
     * - 04 - Program Type
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description for Option type such as Location, RetailLocation, AdditionalServices and ProgramType.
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
     * Code for Option type. Valid values:
     * - 01 - Location
     * - 02 - Retail Location
     * - 03 - Additional Services
     * - 04 - Program Type
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for Option type. Valid values:
     * - 01 - Location
     * - 02 - Retail Location
     * - 03 - Additional Services
     * - 04 - Program Type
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
     * Description for Option type such as Location, RetailLocation, AdditionalServices and ProgramType.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description for Option type such as Location, RetailLocation, AdditionalServices and ProgramType.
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