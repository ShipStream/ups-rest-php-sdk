<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreNotificationResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Pre-Notification response components.
     *
     * @var PreNotificationResponseResponse
     */
    public PreNotificationResponseResponse $response;
    public function definedProperties(): array
    {
        return ['response' => 'Response'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Pre-Notification response components.
     *
     * @return PreNotificationResponseResponse
     */
    public function getResponse(): PreNotificationResponseResponse
    {
        return $this->response;
    }
    /**
     * Contains Pre-Notification response components.
     *
     * @param PreNotificationResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PreNotificationResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
}