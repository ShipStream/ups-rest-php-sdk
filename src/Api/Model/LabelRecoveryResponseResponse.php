<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryResponseResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Status container
     *
     * @var LRResponseResponseStatus
     */
    public LRResponseResponseStatus $responseStatus;
    /**
     * Alert Container. There can be zero to many alert containers with code and description.
     *
     * @var ResponseAlert
     */
    public ResponseAlert $alert;
    /**
     * Transaction Reference Container
     *
     * @var LRResponseTransactionReference
     */
    public LRResponseTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['responseStatus' => 'ResponseStatus', 'alert' => 'Alert', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Status container
     *
     * @return LRResponseResponseStatus
     */
    public function getResponseStatus(): LRResponseResponseStatus
    {
        return $this->responseStatus;
    }
    /**
     * Response Status container
     *
     * @param LRResponseResponseStatus $responseStatus
     *
     * @return self
     */
    public function setResponseStatus(LRResponseResponseStatus $responseStatus): self
    {
        $this->responseStatus = $responseStatus;
        return $this;
    }
    /**
     * Alert Container. There can be zero to many alert containers with code and description.
     *
     * @return ResponseAlert
     */
    public function getAlert(): ResponseAlert
    {
        return $this->alert;
    }
    /**
     * Alert Container. There can be zero to many alert containers with code and description.
     *
     * @param ResponseAlert $alert
     *
     * @return self
     */
    public function setAlert(ResponseAlert $alert): self
    {
        $this->alert = $alert;
        return $this;
    }
    /**
     * Transaction Reference Container
     *
     * @return LRResponseTransactionReference
     */
    public function getTransactionReference(): LRResponseTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * Transaction Reference Container
     *
     * @param LRResponseTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(LRResponseTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
}