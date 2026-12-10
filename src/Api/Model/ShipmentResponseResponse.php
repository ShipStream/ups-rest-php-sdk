<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResponseResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Status Container.
     *
     * @var ResponseResponseStatus
     */
    public ResponseResponseStatus $responseStatus;
    /**
     * Alert Container.  There can be zero to many alert containers with code and description.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<ResponseAlert>|null
     */
    public ?array $alert;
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
     * Alert Container.  There can be zero to many alert containers with code and description.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<ResponseAlert>|null
     */
    public function getAlert(): ?array
    {
        return $this->alert ?? null;
    }
    /**
     * Alert Container.  There can be zero to many alert containers with code and description.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<ResponseAlert>|null $alert
     *
     * @return self
     */
    public function setAlert(?array $alert): self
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