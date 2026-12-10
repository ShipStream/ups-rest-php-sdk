<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class NotificationVoiceMessage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Phone number for receiving Voice Alternate Delivery Location notification and UAP Shipper notification.
     *
     * @var string
     */
    public string $phoneNumber;
    public function definedProperties(): array
    {
        return ['phoneNumber' => 'PhoneNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Phone number for receiving Voice Alternate Delivery Location notification and UAP Shipper notification.
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * Phone number for receiving Voice Alternate Delivery Location notification and UAP Shipper notification.
     *
     * @param string $phoneNumber
     *
     * @return self
     */
    public function setPhoneNumber(string $phoneNumber): self
    {
        $this->phoneNumber = $phoneNumber;
        return $this;
    }
}