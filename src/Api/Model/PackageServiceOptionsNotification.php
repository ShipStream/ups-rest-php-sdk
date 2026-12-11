<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageServiceOptionsNotification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Notification Code.  Valid values:
     * 3 - Receiver Return Notification
     * 6 - QV Email Notification
     * 7 - QV Exception Notification
     * 8 - QV Delivery Notification
     * For Mail Innovations forward shipments, QV Email Notifications are allowed for First Class, Priority Mail, and Expedited Mail Innovation services.
     *
     * @var string
     */
    public string $notificationCode;
    /**
     * Container for the e-mail message.
     *
     * @var PackageServiceOptionsNotificationEMail
     */
    public PackageServiceOptionsNotificationEMail $eMail;
    public function definedProperties(): array
    {
        return ['notificationCode' => 'NotificationCode', 'eMail' => 'EMail'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Notification Code.  Valid values:
     * 3 - Receiver Return Notification
     * 6 - QV Email Notification
     * 7 - QV Exception Notification
     * 8 - QV Delivery Notification
     * For Mail Innovations forward shipments, QV Email Notifications are allowed for First Class, Priority Mail, and Expedited Mail Innovation services.
     *
     * @return string
     */
    public function getNotificationCode(): string
    {
        return $this->notificationCode;
    }
    /**
     * Notification Code.  Valid values:
     * 3 - Receiver Return Notification
     * 6 - QV Email Notification
     * 7 - QV Exception Notification
     * 8 - QV Delivery Notification
     * For Mail Innovations forward shipments, QV Email Notifications are allowed for First Class, Priority Mail, and Expedited Mail Innovation services.
     *
     * @param string $notificationCode
     *
     * @return self
     */
    public function setNotificationCode(string $notificationCode): self
    {
        $this->notificationCode = $notificationCode;
        return $this;
    }
    /**
     * Container for the e-mail message.
     *
     * @return PackageServiceOptionsNotificationEMail
     */
    public function getEMail(): PackageServiceOptionsNotificationEMail
    {
        return $this->eMail;
    }
    /**
     * Container for the e-mail message.
     *
     * @param PackageServiceOptionsNotificationEMail $eMail
     *
     * @return self
     */
    public function setEMail(PackageServiceOptionsNotificationEMail $eMail): self
    {
        $this->eMail = $eMail;
        return $this;
    }
}