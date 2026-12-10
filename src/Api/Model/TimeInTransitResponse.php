<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TimeInTransitResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ValidationList
     */
    public ValidationList $validationList;
    /**
     * @var list<CandidateAddress>
     */
    public array $destinationPickList;
    /**
     * @var list<CandidateAddress>
     */
    public array $originPickList;
    /**
     * @var EmsResponse
     */
    public EmsResponse $emsResponse;
    public function definedProperties(): array
    {
        return ['validationList' => 'validationList', 'destinationPickList' => 'destinationPickList', 'originPickList' => 'originPickList', 'emsResponse' => 'emsResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return ValidationList
     */
    public function getValidationList(): ValidationList
    {
        return $this->validationList;
    }
    /**
     * @param ValidationList $validationList
     *
     * @return self
     */
    public function setValidationList(ValidationList $validationList): self
    {
        $this->validationList = $validationList;
        return $this;
    }
    /**
     * @return list<CandidateAddress>
     */
    public function getDestinationPickList(): array
    {
        return $this->destinationPickList;
    }
    /**
     * @param list<CandidateAddress> $destinationPickList
     *
     * @return self
     */
    public function setDestinationPickList(array $destinationPickList): self
    {
        $this->destinationPickList = $destinationPickList;
        return $this;
    }
    /**
     * @return list<CandidateAddress>
     */
    public function getOriginPickList(): array
    {
        return $this->originPickList;
    }
    /**
     * @param list<CandidateAddress> $originPickList
     *
     * @return self
     */
    public function setOriginPickList(array $originPickList): self
    {
        $this->originPickList = $originPickList;
        return $this;
    }
    /**
     * @return EmsResponse
     */
    public function getEmsResponse(): EmsResponse
    {
        return $this->emsResponse;
    }
    /**
     * @param EmsResponse $emsResponse
     *
     * @return self
     */
    public function setEmsResponse(EmsResponse $emsResponse): self
    {
        $this->emsResponse = $emsResponse;
        return $this;
    }
}