<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AcceptanceAuditPreCheckResponseResponse implements AdditionalPropertiesInterface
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
     * @var list<ResponseAlertDetail>
     */
    public array $alertDetail;
    /**
     * Transaction Reference Container.
     *
     * @var ResponseTransactionReference
     */
    public ResponseTransactionReference $transactionReference;
    public function definedProperties(): array
    {
        return ['responseStatus' => 'ResponseStatus', 'alert' => 'Alert', 'alertDetail' => 'AlertDetail', 'transactionReference' => 'TransactionReference'];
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
     * @return list<ResponseAlertDetail>
     */
    public function getAlertDetail(): array
    {
        return $this->alertDetail;
    }
    /**
     * @param list<ResponseAlertDetail> $alertDetail
     *
     * @return self
     */
    public function setAlertDetail(array $alertDetail): self
    {
        $this->alertDetail = $alertDetail;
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