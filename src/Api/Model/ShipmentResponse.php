<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response container for Shipment response.
     *
     * @var ShipmentResponseResponse
     */
    public ShipmentResponseResponse $response;
    /**
     * Shipment Results container.
     *
     * @var ShipmentResponseShipmentResults
     */
    public ShipmentResponseShipmentResults $shipmentResults;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'shipmentResults' => 'ShipmentResults'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response container for Shipment response.
     *
     * @return ShipmentResponseResponse
     */
    public function getResponse(): ShipmentResponseResponse
    {
        return $this->response;
    }
    /**
     * Response container for Shipment response.
     *
     * @param ShipmentResponseResponse $response
     *
     * @return self
     */
    public function setResponse(ShipmentResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Shipment Results container.
     *
     * @return ShipmentResponseShipmentResults
     */
    public function getShipmentResults(): ShipmentResponseShipmentResults
    {
        return $this->shipmentResults;
    }
    /**
     * Shipment Results container.
     *
     * @param ShipmentResponseShipmentResults $shipmentResults
     *
     * @return self
     */
    public function setShipmentResults(ShipmentResponseShipmentResults $shipmentResults): self
    {
        $this->shipmentResults = $shipmentResults;
        return $this;
    }
}