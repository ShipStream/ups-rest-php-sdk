<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackingListInfoPackageAssociated implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Package number the product should be allocated to ont he packing list.  Required for packaging list and Air Freight Packing list.
     *
     * @var string
     */
    public string $packageNumber;
    /**
     * Amount of Product associated with a package.  Required for packaging list and Air Freight Packing list.
     *
     * @var string
     */
    public string $productAmount;
    /**
     * Product Note.
     *
     * @var string
     */
    public string $productNote;
    public function definedProperties(): array
    {
        return ['packageNumber' => 'PackageNumber', 'productAmount' => 'ProductAmount', 'productNote' => 'ProductNote'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Package number the product should be allocated to ont he packing list.  Required for packaging list and Air Freight Packing list.
     *
     * @return string
     */
    public function getPackageNumber(): string
    {
        return $this->packageNumber;
    }
    /**
     * Package number the product should be allocated to ont he packing list.  Required for packaging list and Air Freight Packing list.
     *
     * @param string $packageNumber
     *
     * @return self
     */
    public function setPackageNumber(string $packageNumber): self
    {
        $this->packageNumber = $packageNumber;
        return $this;
    }
    /**
     * Amount of Product associated with a package.  Required for packaging list and Air Freight Packing list.
     *
     * @return string
     */
    public function getProductAmount(): string
    {
        return $this->productAmount;
    }
    /**
     * Amount of Product associated with a package.  Required for packaging list and Air Freight Packing list.
     *
     * @param string $productAmount
     *
     * @return self
     */
    public function setProductAmount(string $productAmount): self
    {
        $this->productAmount = $productAmount;
        return $this;
    }
    /**
     * Product Note.
     *
     * @return string
     */
    public function getProductNote(): string
    {
        return $this->productNote;
    }
    /**
     * Product Note.
     *
     * @param string $productNote
     *
     * @return self
     */
    public function setProductNote(string $productNote): self
    {
        $this->productNote = $productNote;
        return $this;
    }
}