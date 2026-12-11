<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request Container
     *
     * @var ShipmentRequestRequest
     */
    public ShipmentRequestRequest $request;
    /**
     * Shipment Container
     *
     * @var ShipmentRequestShipment
     */
    public ShipmentRequestShipment $shipment;
    /**
     * Container used to define the properties required by the user to print and/or display the UPS shipping label.  Required for shipment without return service or shipments with PRL return service. Required for Electronic Return Label or Electronic Import Control Label shipments with SubVersion greater than or equal to 1707.
     *
     * @var ShipmentRequestLabelSpecification
     */
    public ShipmentRequestLabelSpecification $labelSpecification;
    /**
     * Container used to allow the user to choose to print a thermal receipt.
     *
     * @var ShipmentRequestReceiptSpecification
     */
    public ShipmentRequestReceiptSpecification $receiptSpecification;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'shipment' => 'Shipment', 'labelSpecification' => 'LabelSpecification', 'receiptSpecification' => 'ReceiptSpecification'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request Container
     *
     * @return ShipmentRequestRequest
     */
    public function getRequest(): ShipmentRequestRequest
    {
        return $this->request;
    }
    /**
     * Request Container
     *
     * @param ShipmentRequestRequest $request
     *
     * @return self
     */
    public function setRequest(ShipmentRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Shipment Container
     *
     * @return ShipmentRequestShipment
     */
    public function getShipment(): ShipmentRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Shipment Container
     *
     * @param ShipmentRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(ShipmentRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
    /**
     * Container used to define the properties required by the user to print and/or display the UPS shipping label.  Required for shipment without return service or shipments with PRL return service. Required for Electronic Return Label or Electronic Import Control Label shipments with SubVersion greater than or equal to 1707.
     *
     * @return ShipmentRequestLabelSpecification
     */
    public function getLabelSpecification(): ShipmentRequestLabelSpecification
    {
        return $this->labelSpecification;
    }
    /**
     * Container used to define the properties required by the user to print and/or display the UPS shipping label.  Required for shipment without return service or shipments with PRL return service. Required for Electronic Return Label or Electronic Import Control Label shipments with SubVersion greater than or equal to 1707.
     *
     * @param ShipmentRequestLabelSpecification $labelSpecification
     *
     * @return self
     */
    public function setLabelSpecification(ShipmentRequestLabelSpecification $labelSpecification): self
    {
        $this->labelSpecification = $labelSpecification;
        return $this;
    }
    /**
     * Container used to allow the user to choose to print a thermal receipt.
     *
     * @return ShipmentRequestReceiptSpecification
     */
    public function getReceiptSpecification(): ShipmentRequestReceiptSpecification
    {
        return $this->receiptSpecification;
    }
    /**
     * Container used to allow the user to choose to print a thermal receipt.
     *
     * @param ShipmentRequestReceiptSpecification $receiptSpecification
     *
     * @return self
     */
    public function setReceiptSpecification(ShipmentRequestReceiptSpecification $receiptSpecification): self
    {
        $this->receiptSpecification = $receiptSpecification;
        return $this;
    }
}