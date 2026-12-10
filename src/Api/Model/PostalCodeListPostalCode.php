<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PostalCodeListPostalCode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Primary postal code.
     *
     * @var string
     */
    public string $primaryPostalCode;
    /**
     * Secondary postal code.
     *
     * @var string
     */
    public string $secondaryPostalCode;
    public function definedProperties(): array
    {
        return ['primaryPostalCode' => 'PrimaryPostalCode', 'secondaryPostalCode' => 'SecondaryPostalCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Primary postal code.
     *
     * @return string
     */
    public function getPrimaryPostalCode(): string
    {
        return $this->primaryPostalCode;
    }
    /**
     * Primary postal code.
     *
     * @param string $primaryPostalCode
     *
     * @return self
     */
    public function setPrimaryPostalCode(string $primaryPostalCode): self
    {
        $this->primaryPostalCode = $primaryPostalCode;
        return $this;
    }
    /**
     * Secondary postal code.
     *
     * @return string
     */
    public function getSecondaryPostalCode(): string
    {
        return $this->secondaryPostalCode;
    }
    /**
     * Secondary postal code.
     *
     * @param string $secondaryPostalCode
     *
     * @return self
     */
    public function setSecondaryPostalCode(string $secondaryPostalCode): self
    {
        $this->secondaryPostalCode = $secondaryPostalCode;
        return $this;
    }
}