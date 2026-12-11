<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class QuantumViewRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @var RequestTransactionReference
     */
    public RequestTransactionReference $transactionReference;
    /**
     * Indicates the action to be taken by the XML service. The only valid value is  'QVEvents'
     *
     * @var string
     */
    public string $requestAction;
    public function definedProperties(): array
    {
        return ['transactionReference' => 'TransactionReference', 'requestAction' => 'RequestAction'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @return RequestTransactionReference
     */
    public function getTransactionReference(): RequestTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @param RequestTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(RequestTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
    /**
     * Indicates the action to be taken by the XML service. The only valid value is  'QVEvents'
     *
     * @return string
     */
    public function getRequestAction(): string
    {
        return $this->requestAction;
    }
    /**
     * Indicates the action to be taken by the XML service. The only valid value is  'QVEvents'
     *
     * @param string $requestAction
     *
     * @return self
     */
    public function setRequestAction(string $requestAction): self
    {
        $this->requestAction = $requestAction;
        return $this;
    }
}