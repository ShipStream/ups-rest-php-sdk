<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupNotificationsEMailNotification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Email address which should receive pre-pickup notification
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Type of event for Pickup Notifications for LTL. Allows up to four events.
     * For valid values, see LTL Event Types in the Appendix.  The values must match a type defined, case sensitive.
     *
     * @var list<string>
     */
    public array $eventType;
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
     * Type of event for Pickup Notifications for LTL. Allows up to four events.
     * For valid values, see LTL Event Types in the Appendix.  The values must match a type defined, case sensitive.
     *
     * @return list<string>
     */
    public function getEventType(): array
    {
        return $this->eventType;
    }
    /**
     * Type of event for Pickup Notifications for LTL. Allows up to four events.
     * For valid values, see LTL Event Types in the Appendix.  The values must match a type defined, case sensitive.
     *
     * @param list<string> $eventType
     *
     * @return self
     */
    public function setEventType(array $eventType): self
    {
        $this->eventType = $eventType;
        return $this;
    }
}