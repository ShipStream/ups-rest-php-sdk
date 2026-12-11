<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LandedCostResponseShipmentPerfStats implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Time taken through the abstraction layer in milliseconds.
     *
     * @var string
     */
    public string $absLayerTime;
    /**
     * Time taken to complete the request.
     *
     * @var string
     */
    public string $fulfillTime;
    /**
     * Time taken to receive the request.
     *
     * @var string
     */
    public string $receiptTime;
    public function definedProperties(): array
    {
        return ['absLayerTime' => 'absLayerTime', 'fulfillTime' => 'fulfillTime', 'receiptTime' => 'receiptTime'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Time taken through the abstraction layer in milliseconds.
     *
     * @return string
     */
    public function getAbsLayerTime(): string
    {
        return $this->absLayerTime;
    }
    /**
     * Time taken through the abstraction layer in milliseconds.
     *
     * @param string $absLayerTime
     *
     * @return self
     */
    public function setAbsLayerTime(string $absLayerTime): self
    {
        $this->absLayerTime = $absLayerTime;
        return $this;
    }
    /**
     * Time taken to complete the request.
     *
     * @return string
     */
    public function getFulfillTime(): string
    {
        return $this->fulfillTime;
    }
    /**
     * Time taken to complete the request.
     *
     * @param string $fulfillTime
     *
     * @return self
     */
    public function setFulfillTime(string $fulfillTime): self
    {
        $this->fulfillTime = $fulfillTime;
        return $this;
    }
    /**
     * Time taken to receive the request.
     *
     * @return string
     */
    public function getReceiptTime(): string
    {
        return $this->receiptTime;
    }
    /**
     * Time taken to receive the request.
     *
     * @param string $receiptTime
     *
     * @return self
     */
    public function setReceiptTime(string $receiptTime): self
    {
        $this->receiptTime = $receiptTime;
        return $this;
    }
}