<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsPreAlertNotification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This container is used for Populating EMailMessage details for PreAlertNotification.
     *
     * @var PreAlertNotificationEMailMessage
     */
    public PreAlertNotificationEMailMessage $eMailMessage;
    /**
     * VoiceMessage container is used for specifying phone number for receiving voice PreAlertNotification.
     *
     * @var PreAlertNotificationVoiceMessage
     */
    public PreAlertNotificationVoiceMessage $voiceMessage;
    /**
     * TextMessage container is used for specifying phone number for receiving text preAlertNotification.
     *
     * @var PreAlertNotificationTextMessage
     */
    public PreAlertNotificationTextMessage $textMessage;
    /**
     * This container is used for providing Language and dialect details for PreAlertNotification.
     *
     * @var PreAlertNotificationLocale
     */
    public PreAlertNotificationLocale $locale;
    public function definedProperties(): array
    {
        return ['eMailMessage' => 'EMailMessage', 'voiceMessage' => 'VoiceMessage', 'textMessage' => 'TextMessage', 'locale' => 'Locale'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This container is used for Populating EMailMessage details for PreAlertNotification.
     *
     * @return PreAlertNotificationEMailMessage
     */
    public function getEMailMessage(): PreAlertNotificationEMailMessage
    {
        return $this->eMailMessage;
    }
    /**
     * This container is used for Populating EMailMessage details for PreAlertNotification.
     *
     * @param PreAlertNotificationEMailMessage $eMailMessage
     *
     * @return self
     */
    public function setEMailMessage(PreAlertNotificationEMailMessage $eMailMessage): self
    {
        $this->eMailMessage = $eMailMessage;
        return $this;
    }
    /**
     * VoiceMessage container is used for specifying phone number for receiving voice PreAlertNotification.
     *
     * @return PreAlertNotificationVoiceMessage
     */
    public function getVoiceMessage(): PreAlertNotificationVoiceMessage
    {
        return $this->voiceMessage;
    }
    /**
     * VoiceMessage container is used for specifying phone number for receiving voice PreAlertNotification.
     *
     * @param PreAlertNotificationVoiceMessage $voiceMessage
     *
     * @return self
     */
    public function setVoiceMessage(PreAlertNotificationVoiceMessage $voiceMessage): self
    {
        $this->voiceMessage = $voiceMessage;
        return $this;
    }
    /**
     * TextMessage container is used for specifying phone number for receiving text preAlertNotification.
     *
     * @return PreAlertNotificationTextMessage
     */
    public function getTextMessage(): PreAlertNotificationTextMessage
    {
        return $this->textMessage;
    }
    /**
     * TextMessage container is used for specifying phone number for receiving text preAlertNotification.
     *
     * @param PreAlertNotificationTextMessage $textMessage
     *
     * @return self
     */
    public function setTextMessage(PreAlertNotificationTextMessage $textMessage): self
    {
        $this->textMessage = $textMessage;
        return $this;
    }
    /**
     * This container is used for providing Language and dialect details for PreAlertNotification.
     *
     * @return PreAlertNotificationLocale
     */
    public function getLocale(): PreAlertNotificationLocale
    {
        return $this->locale;
    }
    /**
     * This container is used for providing Language and dialect details for PreAlertNotification.
     *
     * @param PreAlertNotificationLocale $locale
     *
     * @return self
     */
    public function setLocale(PreAlertNotificationLocale $locale): self
    {
        $this->locale = $locale;
        return $this;
    }
}