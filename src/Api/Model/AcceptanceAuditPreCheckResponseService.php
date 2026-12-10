<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AcceptanceAuditPreCheckResponseService implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * UPS service type code.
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
     * UPS service type code.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * UPS service type code.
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