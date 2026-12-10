<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentResponseResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Status Container.
     *
     * @var VoidResponseResponseStatus
     */
    public VoidResponseResponseStatus $responseStatus;
    /**
     * Alert Container. There can be zero to many alert containers with code and description.
     *
     * @var ResponseAlert
     */
    public ResponseAlert $alert;
    /**
     * Transaction Reference Container.
     *
     * @var VoidResponseTransactionReference
     */
    public VoidResponseTransactionReference $transactionReference;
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
     * @return VoidResponseResponseStatus
     */
    public function getResponseStatus(): VoidResponseResponseStatus
    {
        return $this->responseStatus;
    }
    /**
     * Response Status Container.
     *
     * @param VoidResponseResponseStatus $responseStatus
     *
     * @return self
     */
    public function setResponseStatus(VoidResponseResponseStatus $responseStatus): self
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
     * Transaction Reference Container.
     *
     * @return VoidResponseTransactionReference
     */
    public function getTransactionReference(): VoidResponseTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * Transaction Reference Container.
     *
     * @param VoidResponseTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(VoidResponseTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
}