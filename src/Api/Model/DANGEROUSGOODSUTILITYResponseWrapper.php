<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DANGEROUSGOODSUTILITYResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dangerous Goods Utility Response container for Chemical Reference Data.
     *
     * @var ChemicalReferenceDataResponse
     */
    public ChemicalReferenceDataResponse $chemicalReferenceDataResponse;
    public function definedProperties(): array
    {
        return ['chemicalReferenceDataResponse' => 'ChemicalReferenceDataResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dangerous Goods Utility Response container for Chemical Reference Data.
     *
     * @return ChemicalReferenceDataResponse
     */
    public function getChemicalReferenceDataResponse(): ChemicalReferenceDataResponse
    {
        return $this->chemicalReferenceDataResponse;
    }
    /**
     * Dangerous Goods Utility Response container for Chemical Reference Data.
     *
     * @param ChemicalReferenceDataResponse $chemicalReferenceDataResponse
     *
     * @return self
     */
    public function setChemicalReferenceDataResponse(ChemicalReferenceDataResponse $chemicalReferenceDataResponse): self
    {
        $this->chemicalReferenceDataResponse = $chemicalReferenceDataResponse;
        return $this;
    }
}