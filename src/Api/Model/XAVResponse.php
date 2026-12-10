<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var XAVResponseResponse
     */
    public XAVResponseResponse $response;
    /**
     * Indicates query found a valid match.
     *
     * @var string|null
     */
    public ?string $validAddressIndicator;
    /**
     * Indicates query could not find exact match. Candidate list follows.
     *
     * @var string|null
     */
    public ?string $ambiguousAddressIndicator;
    /**
     * No Candidate found.
     *
     * @var string|null
     */
    public ?string $noCandidatesIndicator;
    /**
     * AddressClassification Container.
     *
     * @var XAVResponseAddressClassification|null
     */
    public ?XAVResponseAddressClassification $addressClassification;
    /**
     * Candidate Container.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<XAVResponseCandidate>|null
     */
    public ?array $candidate;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'validAddressIndicator' => 'ValidAddressIndicator', 'ambiguousAddressIndicator' => 'AmbiguousAddressIndicator', 'noCandidatesIndicator' => 'NoCandidatesIndicator', 'addressClassification' => 'AddressClassification', 'candidate' => 'Candidate'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return XAVResponseResponse
     */
    public function getResponse(): XAVResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param XAVResponseResponse $response
     *
     * @return self
     */
    public function setResponse(XAVResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Indicates query found a valid match.
     *
     * @return string|null
     */
    public function getValidAddressIndicator(): ?string
    {
        return $this->validAddressIndicator ?? null;
    }
    /**
     * Indicates query found a valid match.
     *
     * @param string|null $validAddressIndicator
     *
     * @return self
     */
    public function setValidAddressIndicator(?string $validAddressIndicator): self
    {
        $this->validAddressIndicator = $validAddressIndicator;
        return $this;
    }
    /**
     * Indicates query could not find exact match. Candidate list follows.
     *
     * @return string|null
     */
    public function getAmbiguousAddressIndicator(): ?string
    {
        return $this->ambiguousAddressIndicator ?? null;
    }
    /**
     * Indicates query could not find exact match. Candidate list follows.
     *
     * @param string|null $ambiguousAddressIndicator
     *
     * @return self
     */
    public function setAmbiguousAddressIndicator(?string $ambiguousAddressIndicator): self
    {
        $this->ambiguousAddressIndicator = $ambiguousAddressIndicator;
        return $this;
    }
    /**
     * No Candidate found.
     *
     * @return string|null
     */
    public function getNoCandidatesIndicator(): ?string
    {
        return $this->noCandidatesIndicator ?? null;
    }
    /**
     * No Candidate found.
     *
     * @param string|null $noCandidatesIndicator
     *
     * @return self
     */
    public function setNoCandidatesIndicator(?string $noCandidatesIndicator): self
    {
        $this->noCandidatesIndicator = $noCandidatesIndicator;
        return $this;
    }
    /**
     * AddressClassification Container.
     *
     * @return XAVResponseAddressClassification|null
     */
    public function getAddressClassification(): ?XAVResponseAddressClassification
    {
        return $this->addressClassification ?? null;
    }
    /**
     * AddressClassification Container.
     *
     * @param XAVResponseAddressClassification|null $addressClassification
     *
     * @return self
     */
    public function setAddressClassification(?XAVResponseAddressClassification $addressClassification): self
    {
        $this->addressClassification = $addressClassification;
        return $this;
    }
    /**
     * Candidate Container.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<XAVResponseCandidate>|null
     */
    public function getCandidate(): ?array
    {
        return $this->candidate ?? null;
    }
    /**
     * Candidate Container.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<XAVResponseCandidate>|null $candidate
     *
     * @return self
     */
    public function setCandidate(?array $candidate): self
    {
        $this->candidate = $candidate;
        return $this;
    }
}