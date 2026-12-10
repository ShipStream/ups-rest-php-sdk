<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalReferenceDataResponseChemicalData implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold Chemical details.
     *
     * @var ChemicalDataChemicalDetail
     */
    public ChemicalDataChemicalDetail $chemicalDetail;
    /**
     * Container to hold Proper Shipping Name Detail information.  It will be returned if applies for a given chemical record.
     *
     * @var ChemicalDataProperShippingNameDetail
     */
    public ChemicalDataProperShippingNameDetail $properShippingNameDetail;
    /**
     * @var list<ChemicalDataPackageQuantityLimitDetail>
     */
    public array $packageQuantityLimitDetail;
    public function definedProperties(): array
    {
        return ['chemicalDetail' => 'ChemicalDetail', 'properShippingNameDetail' => 'ProperShippingNameDetail', 'packageQuantityLimitDetail' => 'PackageQuantityLimitDetail'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold Chemical details.
     *
     * @return ChemicalDataChemicalDetail
     */
    public function getChemicalDetail(): ChemicalDataChemicalDetail
    {
        return $this->chemicalDetail;
    }
    /**
     * Container to hold Chemical details.
     *
     * @param ChemicalDataChemicalDetail $chemicalDetail
     *
     * @return self
     */
    public function setChemicalDetail(ChemicalDataChemicalDetail $chemicalDetail): self
    {
        $this->chemicalDetail = $chemicalDetail;
        return $this;
    }
    /**
     * Container to hold Proper Shipping Name Detail information.  It will be returned if applies for a given chemical record.
     *
     * @return ChemicalDataProperShippingNameDetail
     */
    public function getProperShippingNameDetail(): ChemicalDataProperShippingNameDetail
    {
        return $this->properShippingNameDetail;
    }
    /**
     * Container to hold Proper Shipping Name Detail information.  It will be returned if applies for a given chemical record.
     *
     * @param ChemicalDataProperShippingNameDetail $properShippingNameDetail
     *
     * @return self
     */
    public function setProperShippingNameDetail(ChemicalDataProperShippingNameDetail $properShippingNameDetail): self
    {
        $this->properShippingNameDetail = $properShippingNameDetail;
        return $this;
    }
    /**
     * @return list<ChemicalDataPackageQuantityLimitDetail>
     */
    public function getPackageQuantityLimitDetail(): array
    {
        return $this->packageQuantityLimitDetail;
    }
    /**
     * @param list<ChemicalDataPackageQuantityLimitDetail> $packageQuantityLimitDetail
     *
     * @return self
     */
    public function setPackageQuantityLimitDetail(array $packageQuantityLimitDetail): self
    {
        $this->packageQuantityLimitDetail = $packageQuantityLimitDetail;
        return $this;
    }
}