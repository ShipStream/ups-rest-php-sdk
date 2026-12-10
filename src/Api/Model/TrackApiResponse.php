<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TrackApiResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var TrackResponse
     */
    public TrackResponse $trackResponse;
    public function definedProperties(): array
    {
        return ['trackResponse' => 'trackResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return TrackResponse
     */
    public function getTrackResponse(): TrackResponse
    {
        return $this->trackResponse;
    }
    /**
     * @param TrackResponse $trackResponse
     *
     * @return self
     */
    public function setTrackResponse(TrackResponse $trackResponse): self
    {
        $this->trackResponse = $trackResponse;
        return $this;
    }
}