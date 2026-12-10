<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SearchOptionOptionType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for Option type valid values are:
     * 
     * - 01-Location
     * - 02-Retail Location
     * - 03-Additional Services
     * - 04-Program Type
     * - 05-Service Level Option.
     * - 06-End Point Service Offering
     * 
     *
     * @var string
     */
    public string $code;
    public function definedProperties(): array
    {
        return ['code' => 'Code'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Code for Option type valid values are:
     *
     * - 01-Location
     * - 02-Retail Location
     * - 03-Additional Services
     * - 04-Program Type
     * - 05-Service Level Option.
     * - 06-End Point Service Offering
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for Option type valid values are:
     *
     * - 01-Location
     * - 02-Retail Location
     * - 03-Additional Services
     * - 04-Program Type
     * - 05-Service Level Option.
     * - 06-End Point Service Offering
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
}