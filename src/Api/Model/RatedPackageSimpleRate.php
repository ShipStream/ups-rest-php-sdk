<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatedPackageSimpleRate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Simple Rate Code
     * - XS =  Extra Small
     * - S =  Small
     * - M = Medium
     * - L = Large
     * - XL = Extra Large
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
     * Simple Rate Code
     * - XS =  Extra Small
     * - S =  Small
     * - M = Medium
     * - L = Large
     * - XL = Extra Large
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Simple Rate Code
     * - XS =  Extra Small
     * - S =  Small
     * - M = Medium
     * - L = Large
     * - XL = Extra Large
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