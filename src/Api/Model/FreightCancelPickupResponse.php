<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightCancelPickupResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response container.
     *
     * @var FreightCancelPickupResponseResponse
     */
    public FreightCancelPickupResponseResponse $response;
    /**
     * Container which stores the response status
     *
     * @var FreightCancelStatus
     */
    public FreightCancelStatus $freightCancelStatus;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'freightCancelStatus' => 'FreightCancelStatus'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response container.
     *
     * @return FreightCancelPickupResponseResponse
     */
    public function getResponse(): FreightCancelPickupResponseResponse
    {
        return $this->response;
    }
    /**
     * Response container.
     *
     * @param FreightCancelPickupResponseResponse $response
     *
     * @return self
     */
    public function setResponse(FreightCancelPickupResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * Container which stores the response status
     *
     * @return FreightCancelStatus
     */
    public function getFreightCancelStatus(): FreightCancelStatus
    {
        return $this->freightCancelStatus;
    }
    /**
     * Container which stores the response status
     *
     * @param FreightCancelStatus $freightCancelStatus
     *
     * @return self
     */
    public function setFreightCancelStatus(FreightCancelStatus $freightCancelStatus): self
    {
        $this->freightCancelStatus = $freightCancelStatus;
        return $this;
    }
}