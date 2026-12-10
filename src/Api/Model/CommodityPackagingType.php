<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityPackagingType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code associated with the Packaging Type.
     * Refer to Packaging Types in the Appendix for valid values.
     *
     * @var string
     */
    public string $code;
    /**
     * Description for the code associated with the Packaging Type.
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
     * Code associated with the Packaging Type.
     * Refer to Packaging Types in the Appendix for valid values.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code associated with the Packaging Type.
     * Refer to Packaging Types in the Appendix for valid values.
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
     * Description for the code associated with the Packaging Type.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description for the code associated with the Packaging Type.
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