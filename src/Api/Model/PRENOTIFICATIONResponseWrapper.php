<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PRENOTIFICATIONResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Pre-Notification Response container.
     *
     * @var PreNotificationResponse
     */
    public PreNotificationResponse $preNotificationResponse;
    public function definedProperties(): array
    {
        return ['preNotificationResponse' => 'PreNotificationResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Pre-Notification Response container.
     *
     * @return PreNotificationResponse
     */
    public function getPreNotificationResponse(): PreNotificationResponse
    {
        return $this->preNotificationResponse;
    }
    /**
     * Pre-Notification Response container.
     *
     * @param PreNotificationResponse $preNotificationResponse
     *
     * @return self
     */
    public function setPreNotificationResponse(PreNotificationResponse $preNotificationResponse): self
    {
        $this->preNotificationResponse = $preNotificationResponse;
        return $this;
    }
}