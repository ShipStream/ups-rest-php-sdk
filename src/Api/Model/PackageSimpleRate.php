<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageSimpleRate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * SimpleRate code.  Valid Values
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
    /**
     * Simple Rate description of the code above.  Currently ignored if provided in the Request. Length is not validated.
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
     * SimpleRate code.  Valid Values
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
     * SimpleRate code.  Valid Values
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
    /**
     * Simple Rate description of the code above.  Currently ignored if provided in the Request. Length is not validated.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Simple Rate description of the code above.  Currently ignored if provided in the Request. Length is not validated.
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