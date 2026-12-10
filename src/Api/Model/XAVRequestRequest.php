<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVRequestRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Not Used.
     *
     * @var string
     */
    public string $subVersion;
    /**
     * Identifies the optional processing to be performed. If not present or invalid value then an error will be sent back.
     * 
     * Valid values:
     * 
     * - 1 - Address Validation
     * - 2 - Address Classification
     * - 3 - Address Validation and Address Classification.
     * 
     * For a list of valid values, refer to Address Validation API Supported Countries or Territories in the Appendix.
     * 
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
        return ['subVersion' => 'SubVersion', 'requestOption' => 'RequestOption', 'transactionReference' => 'TransactionReference'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
     * Identifies the optional processing to be performed. If not present or invalid value then an error will be sent back.
     *
     * Valid values:
     *
     * - 1 - Address Validation
     * - 2 - Address Classification
     * - 3 - Address Validation and Address Classification.
     *
     * For a list of valid values, refer to Address Validation API Supported Countries or Territories in the Appendix.
     *
     * @return string
     */
    public function getRequestOption(): string
    {
        return $this->requestOption;
    }
    /**
     * Identifies the optional processing to be performed. If not present or invalid value then an error will be sent back.
     *
     * Valid values:
     *
     * - 1 - Address Validation
     * - 2 - Address Classification
     * - 3 - Address Validation and Address Classification.
     *
     * For a list of valid values, refer to Address Validation API Supported Countries or Territories in the Appendix.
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