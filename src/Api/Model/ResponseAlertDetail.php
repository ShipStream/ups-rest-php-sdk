<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ResponseAlertDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Warning code returned by the system.
     *
     * @var string
     */
    public string $code;
    /**
     * Warning messages returned by the system.
     *
     * @var string
     */
    public string $description;
    /**
     * Provides more information about the element that represents the alert.
     *
     * @var AlertDetailElementLevelInformation
     */
    public AlertDetailElementLevelInformation $elementLevelInformation;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description', 'elementLevelInformation' => 'ElementLevelInformation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Warning code returned by the system.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Warning code returned by the system.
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
     * Warning messages returned by the system.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Warning messages returned by the system.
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
    /**
     * Provides more information about the element that represents the alert.
     *
     * @return AlertDetailElementLevelInformation
     */
    public function getElementLevelInformation(): AlertDetailElementLevelInformation
    {
        return $this->elementLevelInformation;
    }
    /**
     * Provides more information about the element that represents the alert.
     *
     * @param AlertDetailElementLevelInformation $elementLevelInformation
     *
     * @return self
     */
    public function setElementLevelInformation(AlertDetailElementLevelInformation $elementLevelInformation): self
    {
        $this->elementLevelInformation = $elementLevelInformation;
        return $this;
    }
}