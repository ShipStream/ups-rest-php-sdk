<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipPickupNotificationsEMailNotification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Email address which should receive pre-pickup notification
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Type of event for POM Notification. Add up to four events.
     * 01 = PICKUP_REQUEST_CONFIRM
     * 02 = DRIVER_EN_ROUTE
     * 03 = PICKUP_SECURED
     * 04 = PICKUP_EXCEPTION
     *
     * @var string
     */
    public string $eventType;
    public function definedProperties(): array
    {
        return ['eMailAddress' => 'EMailAddress', 'eventType' => 'EventType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Email address which should receive pre-pickup notification
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Email address which should receive pre-pickup notification
     *
     * @param string $eMailAddress
     *
     * @return self
     */
    public function setEMailAddress(string $eMailAddress): self
    {
        $this->eMailAddress = $eMailAddress;
        return $this;
    }
    /**
     * Type of event for POM Notification. Add up to four events.
     * 01 = PICKUP_REQUEST_CONFIRM
     * 02 = DRIVER_EN_ROUTE
     * 03 = PICKUP_SECURED
     * 04 = PICKUP_EXCEPTION
     *
     * @return string
     */
    public function getEventType(): string
    {
        return $this->eventType;
    }
    /**
     * Type of event for POM Notification. Add up to four events.
     * 01 = PICKUP_REQUEST_CONFIRM
     * 02 = DRIVER_EN_ROUTE
     * 03 = PICKUP_SECURED
     * 04 = PICKUP_EXCEPTION
     *
     * @param string $eventType
     *
     * @return self
     */
    public function setEventType(string $eventType): self
    {
        $this->eventType = $eventType;
        return $this;
    }
}