<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ElementLevelInformationElementIdentifier implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Represents the type of element. Possible values are 'P' and 'C'.
     *
     * @var string
     */
    public string $code;
    /**
     * Represents the value of element.
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Represents the type of element. Possible values are 'P' and 'C'.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Represents the type of element. Possible values are 'P' and 'C'.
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
     * Represents the value of element.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * Represents the value of element.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
}