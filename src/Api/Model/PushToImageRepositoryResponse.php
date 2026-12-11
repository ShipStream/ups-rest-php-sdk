<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PushToImageRepositoryResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response container.
     *
     * @var PushToImageRepositoryResponseResponse
     */
    public PushToImageRepositoryResponseResponse $response;
    /**
     * FormsGroupID is a consolidated ID representing one or multiple DocumentID(s).
     *
     * @var string
     */
    public string $formsGroupID;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'formsGroupID' => 'FormsGroupID'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response container.
     *
     * @return PushToImageRepositoryResponseResponse
     */
    public function getResponse(): PushToImageRepositoryResponseResponse
    {
        return $this->response;
    }
    /**
     * Response container.
     *
     * @param PushToImageRepositoryResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PushToImageRepositoryResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * FormsGroupID is a consolidated ID representing one or multiple DocumentID(s).
     *
     * @return string
     */
    public function getFormsGroupID(): string
    {
        return $this->formsGroupID;
    }
    /**
     * FormsGroupID is a consolidated ID representing one or multiple DocumentID(s).
     *
     * @param string $formsGroupID
     *
     * @return self
     */
    public function setFormsGroupID(string $formsGroupID): self
    {
        $this->formsGroupID = $formsGroupID;
        return $this;
    }
}