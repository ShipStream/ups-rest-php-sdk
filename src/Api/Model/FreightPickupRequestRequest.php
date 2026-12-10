<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Type of shipping.
     * Valid value: 1 - Ground
     *
     * @var string
     */
    public string $requestOption;
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @var RequestTransactionReference
     */
    public RequestTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['requestOption' => 'RequestOption', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Type of shipping.
     * Valid value: 1 - Ground
     *
     * @return string
     */
    public function getRequestOption(): string
    {
        return $this->requestOption;
    }
    /**
     * Type of shipping.
     * Valid value: 1 - Ground
     *
     * @param string $requestOption
     *
     * @return self
     */
    public function setRequestOption(string $requestOption): self
    {
        $this->requestOption = $requestOption;
        return $this;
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
}