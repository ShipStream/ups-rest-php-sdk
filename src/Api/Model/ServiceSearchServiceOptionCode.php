<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ServiceSearchServiceOptionCode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code that defines the optional service.
     * 
     * Valid values:
     * - 01 - Saturday pickup.
     * 
     * Only valid for air service.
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
     * Code that defines the optional service.
     *
     * Valid values:
     * - 01 - Saturday pickup.
     *
     * Only valid for air service.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code that defines the optional service.
     *
     * Valid values:
     * - 01 - Saturday pickup.
     *
     * Only valid for air service.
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