<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var RateResponseResponse
     */
    public RateResponseResponse $response;
    /**
     * RatedShipment Container.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RateResponseRatedShipment>
     */
    public array $ratedShipment;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'ratedShipment' => 'RatedShipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return RateResponseResponse
     */
    public function getResponse(): RateResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param RateResponseResponse $response
     *
     * @return self
     */
    public function setResponse(RateResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * RatedShipment Container.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RateResponseRatedShipment>
     */
    public function getRatedShipment(): array
    {
        return $this->ratedShipment;
    }
    /**
     * RatedShipment Container.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RateResponseRatedShipment> $ratedShipment
     *
     * @return self
     */
    public function setRatedShipment(array $ratedShipment): self
    {
        $this->ratedShipment = $ratedShipment;
        return $this;
    }
}