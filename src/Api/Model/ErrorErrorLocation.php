<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ErrorErrorLocation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Xpath name of the element in error. This is a valid Xpath pointing to an element in the request document.
     *
     * @var string
     */
    public string $errorLocationElementName;
    /**
     * The name of the attribute in error. This is the name of the attribute contained by the Error Location element.
     *
     * @var string
     */
    public string $errorLocationAttributeName;
    public function definedProperties(): array
    {
        return ['errorLocationElementName' => 'ErrorLocationElementName', 'errorLocationAttributeName' => 'ErrorLocationAttributeName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Xpath name of the element in error. This is a valid Xpath pointing to an element in the request document.
     *
     * @return string
     */
    public function getErrorLocationElementName(): string
    {
        return $this->errorLocationElementName;
    }
    /**
     * The Xpath name of the element in error. This is a valid Xpath pointing to an element in the request document.
     *
     * @param string $errorLocationElementName
     *
     * @return self
     */
    public function setErrorLocationElementName(string $errorLocationElementName): self
    {
        $this->errorLocationElementName = $errorLocationElementName;
        return $this;
    }
    /**
     * The name of the attribute in error. This is the name of the attribute contained by the Error Location element.
     *
     * @return string
     */
    public function getErrorLocationAttributeName(): string
    {
        return $this->errorLocationAttributeName;
    }
    /**
     * The name of the attribute in error. This is the name of the attribute contained by the Error Location element.
     *
     * @param string $errorLocationAttributeName
     *
     * @return self
     */
    public function setErrorLocationAttributeName(string $errorLocationAttributeName): self
    {
        $this->errorLocationAttributeName = $errorLocationAttributeName;
        return $this;
    }
}