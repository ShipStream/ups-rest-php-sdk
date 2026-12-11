<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TrackSubsServiceErrorResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var ErrorResponseWrapper
     */
    public ErrorResponseWrapper $response;
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @var list<string>
     */
    public array $invalidTrackingNumbers;
    public function definedProperties(): array
    {
        return ['response' => 'response', 'invalidTrackingNumbers' => 'invalidTrackingNumbers'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return ErrorResponseWrapper
     */
    public function getResponse(): ErrorResponseWrapper
    {
        return $this->response;
    }
    /**
     * @param ErrorResponseWrapper $response
     *
     * @return self
     */
    public function setResponse(ErrorResponseWrapper $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @return list<string>
     */
    public function getInvalidTrackingNumbers(): array
    {
        return $this->invalidTrackingNumbers;
    }
    /**
     * List of tracking numbers associated with errors preventing subscription creation.
     *
     * @param list<string> $invalidTrackingNumbers
     *
     * @return self
     */
    public function setInvalidTrackingNumbers(array $invalidTrackingNumbers): self
    {
        $this->invalidTrackingNumbers = $invalidTrackingNumbers;
        return $this;
    }
}