<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SearchOptionRelation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Applicable for Additional Services and Program Types.
     * 
     * Valid values:
     * 
     * - 01 - And (Default)
     * - 02 - Or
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
     * Applicable for Additional Services and Program Types.
     *
     * Valid values:
     *
     * - 01 - And (Default)
     * - 02 - Or
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Applicable for Additional Services and Program Types.
     *
     * Valid values:
     *
     * - 01 - And (Default)
     * - 02 - Or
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