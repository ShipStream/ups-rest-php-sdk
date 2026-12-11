<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVResponseAddressClassification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains the classification code of the input address.
     * 
     * Valid values:
     * 
     * - 0 - UnClassified
     * - 1 - Commercial
     * - 2 - Residential
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Contains the text description of the address classification code: UnClassified, Commercial, Residential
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
     * Contains the classification code of the input address.
     *
     * Valid values:
     *
     * - 0 - UnClassified
     * - 1 - Commercial
     * - 2 - Residential
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Contains the classification code of the input address.
     *
     * Valid values:
     *
     * - 0 - UnClassified
     * - 1 - Commercial
     * - 2 - Residential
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
     * Contains the text description of the address classification code: UnClassified, Commercial, Residential
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Contains the text description of the address classification code: UnClassified, Commercial, Residential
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