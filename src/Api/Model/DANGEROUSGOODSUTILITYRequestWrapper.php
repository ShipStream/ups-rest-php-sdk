<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DANGEROUSGOODSUTILITYRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dangerous Goods Utility Request container for Chemical Reference Data.
     *
     * @var ChemicalReferenceDataRequest
     */
    public ChemicalReferenceDataRequest $chemicalReferenceDataRequest;
    public function definedProperties(): array
    {
        return ['chemicalReferenceDataRequest' => 'ChemicalReferenceDataRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dangerous Goods Utility Request container for Chemical Reference Data.
     *
     * @return ChemicalReferenceDataRequest
     */
    public function getChemicalReferenceDataRequest(): ChemicalReferenceDataRequest
    {
        return $this->chemicalReferenceDataRequest;
    }
    /**
     * Dangerous Goods Utility Request container for Chemical Reference Data.
     *
     * @param ChemicalReferenceDataRequest $chemicalReferenceDataRequest
     *
     * @return self
     */
    public function setChemicalReferenceDataRequest(ChemicalReferenceDataRequest $chemicalReferenceDataRequest): self
    {
        $this->chemicalReferenceDataRequest = $chemicalReferenceDataRequest;
        return $this;
    }
}