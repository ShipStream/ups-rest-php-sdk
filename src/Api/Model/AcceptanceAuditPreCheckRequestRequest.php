<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AcceptanceAuditPreCheckRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Enables the user to specify optional processing.
     * 
     * Currently, there is no optional process in Dangerous Goods Utility WS.
     *
     * @var string
     */
    public string $requestOption;
    /**
     * Not Used.
     *
     * @var string
     */
    public string $subVersion;
    /**
     * TransactionReference identifies transactions between client and server.
     *
     * @var RequestTransactionReference
     */
    public RequestTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['requestOption' => 'RequestOption', 'subVersion' => 'SubVersion', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Enables the user to specify optional processing.
     *
     * Currently, there is no optional process in Dangerous Goods Utility WS.
     *
     * @return string
     */
    public function getRequestOption(): string
    {
        return $this->requestOption;
    }
    /**
     * Enables the user to specify optional processing.
     *
     * Currently, there is no optional process in Dangerous Goods Utility WS.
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
     * Not Used.
     *
     * @return string
     */
    public function getSubVersion(): string
    {
        return $this->subVersion;
    }
    /**
     * Not Used.
     *
     * @param string $subVersion
     *
     * @return self
     */
    public function setSubVersion(string $subVersion): self
    {
        $this->subVersion = $subVersion;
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