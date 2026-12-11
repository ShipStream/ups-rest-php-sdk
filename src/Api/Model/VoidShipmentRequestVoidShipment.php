<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentRequestVoidShipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Unique key to tag shipments in shipping history. It could be MyUPS registration Number or any unique identifier.
     *
     * @var string
     */
    public string $shippingHistoryUserKey;
    /**
     * The shipment's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case.
     *
     * @var string
     */
    public string $shipmentIdentificationNumber;
    /**
     * The package's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case
     *
     * @var list<string>
     */
    public array $trackingNumber;
    public function definedProperties(): array
    {
        return ['shippingHistoryUserKey' => 'ShippingHistoryUserKey', 'shipmentIdentificationNumber' => 'ShipmentIdentificationNumber', 'trackingNumber' => 'TrackingNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Unique key to tag shipments in shipping history. It could be MyUPS registration Number or any unique identifier.
     *
     * @return string
     */
    public function getShippingHistoryUserKey(): string
    {
        return $this->shippingHistoryUserKey;
    }
    /**
     * Unique key to tag shipments in shipping history. It could be MyUPS registration Number or any unique identifier.
     *
     * @param string $shippingHistoryUserKey
     *
     * @return self
     */
    public function setShippingHistoryUserKey(string $shippingHistoryUserKey): self
    {
        $this->shippingHistoryUserKey = $shippingHistoryUserKey;
        return $this;
    }
    /**
     * The shipment's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case.
     *
     * @return string
     */
    public function getShipmentIdentificationNumber(): string
    {
        return $this->shipmentIdentificationNumber;
    }
    /**
     * The shipment's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case.
     *
     * @param string $shipmentIdentificationNumber
     *
     * @return self
     */
    public function setShipmentIdentificationNumber(string $shipmentIdentificationNumber): self
    {
        $this->shipmentIdentificationNumber = $shipmentIdentificationNumber;
        return $this;
    }
    /**
     * The package's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case
     *
     * @return list<string>
     */
    public function getTrackingNumber(): array
    {
        return $this->trackingNumber;
    }
    /**
     * The package's identification number  Alpha-numeric. Must pass 1Z rules. Must be upper case
     *
     * @param list<string> $trackingNumber
     *
     * @return self
     */
    public function setTrackingNumber(array $trackingNumber): self
    {
        $this->trackingNumber = $trackingNumber;
        return $this;
    }
}