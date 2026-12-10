<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PRENOTIFICATIONRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Pre-Notification Request.
     *
     * @var PreNotificationRequest
     */
    public PreNotificationRequest $preNotificationRequest;
    public function definedProperties(): array
    {
        return ['preNotificationRequest' => 'PreNotificationRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Pre-Notification Request.
     *
     * @return PreNotificationRequest
     */
    public function getPreNotificationRequest(): PreNotificationRequest
    {
        return $this->preNotificationRequest;
    }
    /**
     * Pre-Notification Request.
     *
     * @param PreNotificationRequest $preNotificationRequest
     *
     * @return self
     */
    public function setPreNotificationRequest(PreNotificationRequest $preNotificationRequest): self
    {
        $this->preNotificationRequest = $preNotificationRequest;
        return $this;
    }
}