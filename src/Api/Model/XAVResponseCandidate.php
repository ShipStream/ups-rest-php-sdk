<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVResponseCandidate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * AddressClassification Container.
     *
     * @var CandidateAddressClassification|null
     */
    public ?CandidateAddressClassification $addressClassification;
    /**
     * @var list<CandidateAddressKeyFormat>
     */
    public array $addressKeyFormat;
    public function definedProperties(): array
    {
        return ['addressClassification' => 'AddressClassification', 'addressKeyFormat' => 'AddressKeyFormat'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * AddressClassification Container.
     *
     * @return CandidateAddressClassification|null
     */
    public function getAddressClassification(): ?CandidateAddressClassification
    {
        return $this->addressClassification ?? null;
    }
    /**
     * AddressClassification Container.
     *
     * @param CandidateAddressClassification|null $addressClassification
     *
     * @return self
     */
    public function setAddressClassification(?CandidateAddressClassification $addressClassification): self
    {
        $this->addressClassification = $addressClassification;
        return $this;
    }
    /**
     * @return list<CandidateAddressKeyFormat>
     */
    public function getAddressKeyFormat(): array
    {
        return $this->addressKeyFormat;
    }
    /**
     * @param list<CandidateAddressKeyFormat> $addressKeyFormat
     *
     * @return self
     */
    public function setAddressKeyFormat(array $addressKeyFormat): self
    {
        $this->addressKeyFormat = $addressKeyFormat;
        return $this;
    }
}