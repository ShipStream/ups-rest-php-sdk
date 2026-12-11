<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Optional processing. No options  Not used. Left for future uses
     *
     * @var string
     */
    public string $requestOption;
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @var VoidRequestTransactionReference
     */
    public VoidRequestTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['requestOption' => 'RequestOption', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Optional processing. No options  Not used. Left for future uses
     *
     * @return string
     */
    public function getRequestOption(): string
    {
        return $this->requestOption;
    }
    /**
     * Optional processing. No options  Not used. Left for future uses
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
     * @return VoidRequestTransactionReference
     */
    public function getTransactionReference(): VoidRequestTransactionReference
    {
        return $this->transactionReference;
    }
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @param VoidRequestTransactionReference $transactionReference
     *
     * @return self
     */
    public function setTransactionReference(VoidRequestTransactionReference $transactionReference): self
    {
        $this->transactionReference = $transactionReference;
        return $this;
    }
}