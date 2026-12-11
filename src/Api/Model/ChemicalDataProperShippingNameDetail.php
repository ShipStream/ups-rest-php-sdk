<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalDataProperShippingNameDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.
     *
     * @var string
     */
    public string $properShippingName;
    public function definedProperties(): array
    {
        return ['properShippingName' => 'ProperShippingName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.
     *
     * @return string
     */
    public function getProperShippingName(): string
    {
        return $this->properShippingName;
    }
    /**
     * The Proper Shipping Name assigned by ADR, CFR or IATA.
     *
     * @param string $properShippingName
     *
     * @return self
     */
    public function setProperShippingName(string $properShippingName): self
    {
        $this->properShippingName = $properShippingName;
        return $this;
    }
}