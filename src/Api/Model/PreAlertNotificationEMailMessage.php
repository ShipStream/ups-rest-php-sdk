<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreAlertNotificationEMailMessage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * EMailAddress where PreAlertNotification is sent.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * This is used for notification when EMailAddress for PreAlertNotification is undeliverable.
     *
     * @var string
     */
    public string $undeliverableEMailAddress;
    public function definedProperties(): array
    {
        return ['eMailAddress' => 'EMailAddress', 'undeliverableEMailAddress' => 'UndeliverableEMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * EMailAddress where PreAlertNotification is sent.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * EMailAddress where PreAlertNotification is sent.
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
     * This is used for notification when EMailAddress for PreAlertNotification is undeliverable.
     *
     * @return string
     */
    public function getUndeliverableEMailAddress(): string
    {
        return $this->undeliverableEMailAddress;
    }
    /**
     * This is used for notification when EMailAddress for PreAlertNotification is undeliverable.
     *
     * @param string $undeliverableEMailAddress
     *
     * @return self
     */
    public function setUndeliverableEMailAddress(string $undeliverableEMailAddress): self
    {
        $this->undeliverableEMailAddress = $undeliverableEMailAddress;
        return $this;
    }
}