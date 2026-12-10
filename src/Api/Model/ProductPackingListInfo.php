<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ProductPackingListInfo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<PackingListInfoPackageAssociated>
     */
    public array $packageAssociated;
    public function definedProperties(): array
    {
        return ['packageAssociated' => 'PackageAssociated'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<PackingListInfoPackageAssociated>
     */
    public function getPackageAssociated(): array
    {
        return $this->packageAssociated;
    }
    /**
     * @param list<PackingListInfoPackageAssociated> $packageAssociated
     *
     * @return self
     */
    public function setPackageAssociated(array $packageAssociated): self
    {
        $this->packageAssociated = $packageAssociated;
        return $this;
    }
}