<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var FreightShipResponseResponse
     */
    public FreightShipResponseResponse $response;
    /**
     * ShipmentResults Container.
     *
     * @var FreightShipResponseShipmentResults
     */
    public FreightShipResponseShipmentResults $shipmentResults;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'shipmentResults' => 'ShipmentResults'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return FreightShipResponseResponse
     */
    public function getResponse(): FreightShipResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param FreightShipResponseResponse $response
     *
     * @return self
     */
    public function setResponse(FreightShipResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * ShipmentResults Container.
     *
     * @return FreightShipResponseShipmentResults
     */
    public function getShipmentResults(): FreightShipResponseShipmentResults
    {
        return $this->shipmentResults;
    }
    /**
     * ShipmentResults Container.
     *
     * @param FreightShipResponseShipmentResults $shipmentResults
     *
     * @return self
     */
    public function setShipmentResults(FreightShipResponseShipmentResults $shipmentResults): self
    {
        $this->shipmentResults = $shipmentResults;
        return $this;
    }
}