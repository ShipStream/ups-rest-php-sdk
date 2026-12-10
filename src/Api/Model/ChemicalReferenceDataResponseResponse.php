<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ChemicalReferenceDataResponseResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Status Container.
     *
     * @var ResponseResponseStatus
     */
    public ResponseResponseStatus $responseStatus;
    /**
     * @var list<ResponseAlert>
     */
    public array $alert;
    /**
     * Transaction Reference Container.
     *
     * @var ResponseTransactionReference
     */
    public ResponseTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['responseStatus' => 'ResponseStatus', 'alert' => 'Alert', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Status Container.
     *
     * @return ResponseResponseStatus
     */
    public function getResponseStatus(): ResponseResponseStatus
    {
        return $this->responseStatus;
    }
    /**
     * Response Status Container.
     *
     * @param ResponseResponseStatus $responseStatus
     *
     * @return self
     */
    public function setResponseStatus(ResponseResponseStatus $responseStatus): self
    {
        $this->responseStatus = $responseStatus;
        return $this;
    }
    /**
     * @return list<ResponseAlert>
     */
    public function getAlert(): array
    {
        return $this->alert;
    }
    /**
     * @param list<ResponseAlert> $alert
     *
     * @return self
     */
    public function setAlert(array $alert): self
    {
        $this->alert = $alert;
        return $this;
    }
    /**
     * Transaction Reference Container.
     *
     * @return ResponseTransactionReference
     */
    public function getTransactionReference(): ResponseTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * Transaction Reference Container.
     *
     * @param ResponseTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(ResponseTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
}