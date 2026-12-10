<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UploadResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response container.
     *
     * @var UploadResponseResponse
     */
    public UploadResponseResponse $response;
    /**
     * The container for DocumentID(s).
     *
     * @var UploadResponseFormsHistoryDocumentID
     */
    public UploadResponseFormsHistoryDocumentID $formsHistoryDocumentID;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'formsHistoryDocumentID' => 'FormsHistoryDocumentID'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response container.
     *
     * @return UploadResponseResponse
     */
    public function getResponse(): UploadResponseResponse
    {
        return $this->response;
    }
    /**
     * Response container.
     *
     * @param UploadResponseResponse $response
     *
     * @return self
     */
    public function setResponse(UploadResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * The container for DocumentID(s).
     *
     * @return UploadResponseFormsHistoryDocumentID
     */
    public function getFormsHistoryDocumentID(): UploadResponseFormsHistoryDocumentID
    {
        return $this->formsHistoryDocumentID;
    }
    /**
     * The container for DocumentID(s).
     *
     * @param UploadResponseFormsHistoryDocumentID $formsHistoryDocumentID
     *
     * @return self
     */
    public function setFormsHistoryDocumentID(UploadResponseFormsHistoryDocumentID $formsHistoryDocumentID): self
    {
        $this->formsHistoryDocumentID = $formsHistoryDocumentID;
        return $this;
    }
}