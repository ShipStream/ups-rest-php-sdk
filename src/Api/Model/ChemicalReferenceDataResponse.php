<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalReferenceDataResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Dangerous Goods Utility Chemical Reference Data response components.
     *
     * @var ChemicalReferenceDataResponseResponse
     */
    public ChemicalReferenceDataResponseResponse $response;
    /**
     * @var list<ChemicalReferenceDataResponseChemicalData>
     */
    public array $chemicalData;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'chemicalData' => 'ChemicalData'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Dangerous Goods Utility Chemical Reference Data response components.
     *
     * @return ChemicalReferenceDataResponseResponse
     */
    public function getResponse(): ChemicalReferenceDataResponseResponse
    {
        return $this->response;
    }
    /**
     * Contains Dangerous Goods Utility Chemical Reference Data response components.
     *
     * @param ChemicalReferenceDataResponseResponse $response
     *
     * @return self
     */
    public function setResponse(ChemicalReferenceDataResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * @return list<ChemicalReferenceDataResponseChemicalData>
     */
    public function getChemicalData(): array
    {
        return $this->chemicalData;
    }
    /**
     * @param list<ChemicalReferenceDataResponseChemicalData> $chemicalData
     *
     * @return self
     */
    public function setChemicalData(array $chemicalData): self
    {
        $this->chemicalData = $chemicalData;
        return $this;
    }
}