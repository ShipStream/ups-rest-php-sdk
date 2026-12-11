<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PushToImageRepositoryRequestFormsHistoryDocumentID implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * DocumentID represents a document uploaded to Forms History.
     *
     * @var list<string>
     */
    public array $documentID;
    public function definedProperties(): array
    {
        return ['documentID' => 'DocumentID'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * DocumentID represents a document uploaded to Forms History.
     *
     * @return list<string>
     */
    public function getDocumentID(): array
    {
        return $this->documentID;
    }
    /**
     * DocumentID represents a document uploaded to Forms History.
     *
     * @param list<string> $documentID
     *
     * @return self
     */
    public function setDocumentID(array $documentID): self
    {
        $this->documentID = $documentID;
        return $this;
    }
}