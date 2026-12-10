<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PreAlertNotificationVoiceMessage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Phone number for receiving Voice PreAlertNotification.  Valid values are 0 – 9.
     * 
     * If the country or territory of the message recipient is US, PR, CA, and VI, the layout is:
     * 
     * 1, area code, 7 digit phone number or
     * 
     * 1, area code, 7 digit phone number, 4 digit extension number.
     * 
     * For other countries or territories, the layout is country or territory code, area code, 7 digit number.
     * 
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
     * Phone number for receiving Voice PreAlertNotification.  Valid values are 0 – 9.
     *
     * If the country or territory of the message recipient is US, PR, CA, and VI, the layout is:
     *
     * 1, area code, 7 digit phone number or
     *
     * 1, area code, 7 digit phone number, 4 digit extension number.
     *
     * For other countries or territories, the layout is country or territory code, area code, 7 digit number.
     *
     * @return string
     */
    public function getPhoneNumber(): string
    {
        return $this->phoneNumber;
    }
    /**
     * Phone number for receiving Voice PreAlertNotification.  Valid values are 0 – 9.
     *
     * If the country or territory of the message recipient is US, PR, CA, and VI, the layout is:
     *
     * 1, area code, 7 digit phone number or
     *
     * 1, area code, 7 digit phone number, 4 digit extension number.
     *
     * For other countries or territories, the layout is country or territory code, area code, 7 digit number.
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