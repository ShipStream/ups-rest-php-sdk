<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorResponseResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Transaction Reference Container.
     *
     * @var ResponseTransactionReference
     */
    public ResponseTransactionReference $transactionReference;
    /**
     * Identifies the success or failure of the interchange.
     * 1-Success
     * 0-Failure
     *
     * @var string
     */
    public string $responseStatusCode;
    /**
     * Describes the Response Status Code.
     *
     * @var string
     */
    public string $responseStatusDescription;
    /**
     * @var ResponseError
     */
    public ResponseError $error;
    public function definedProperties(): array
    {
        return ['transactionReference' => 'TransactionReference', 'responseStatusCode' => 'ResponseStatusCode', 'responseStatusDescription' => 'ResponseStatusDescription', 'error' => 'Error'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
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
    /**
     * Identifies the success or failure of the interchange.
     * 1-Success
     * 0-Failure
     *
     * @return string
     */
    public function getResponseStatusCode(): string
    {
        return $this->responseStatusCode;
    }
    /**
     * Identifies the success or failure of the interchange.
     * 1-Success
     * 0-Failure
     *
     * @param string $responseStatusCode
     *
     * @return self
     */
    public function setResponseStatusCode(string $responseStatusCode): self
    {
        $this->responseStatusCode = $responseStatusCode;
        return $this;
    }
    /**
     * Describes the Response Status Code.
     *
     * @return string
     */
    public function getResponseStatusDescription(): string
    {
        return $this->responseStatusDescription;
    }
    /**
     * Describes the Response Status Code.
     *
     * @param string $responseStatusDescription
     *
     * @return self
     */
    public function setResponseStatusDescription(string $responseStatusDescription): self
    {
        $this->responseStatusDescription = $responseStatusDescription;
        return $this;
    }
    /**
     * @return ResponseError
     */
    public function getError(): ResponseError
    {
        return $this->error;
    }
    /**
     * @param ResponseError $error
     *
     * @return self
     */
    public function setError(ResponseError $error): self
    {
        $this->error = $error;
        return $this;
    }
}