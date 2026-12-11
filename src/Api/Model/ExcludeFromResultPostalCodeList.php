<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExcludeFromResultPostalCodeList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<PostalCodeListPostalCode>
     */
    public array $postalCode;
    public function definedProperties(): array
    {
        return ['postalCode' => 'PostalCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<PostalCodeListPostalCode>
     */
    public function getPostalCode(): array
    {
        return $this->postalCode;
    }
    /**
     * @param list<PostalCodeListPostalCode> $postalCode
     *
     * @return self
     */
    public function setPostalCode(array $postalCode): self
    {
        $this->postalCode = $postalCode;
        return $this;
    }
}