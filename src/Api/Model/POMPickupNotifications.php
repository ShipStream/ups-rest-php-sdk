<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class POMPickupNotifications implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of company
     *
     * @var string
     */
    public string $companyName;
    /**
     * @var list<PickupNotificationsEMailNotification>
     */
    public array $eMailNotification;
    /**
     * Alternate email address to receive notifications regarding a failed email.
     *
     * @var string
     */
    public string $failedEMail;
    public function definedProperties(): array
    {
        return ['companyName' => 'CompanyName', 'eMailNotification' => 'EMailNotification', 'failedEMail' => 'FailedEMail'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Name of company
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Name of company
     *
     * @param string $companyName
     *
     * @return self
     */
    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;
        return $this;
    }
    /**
     * @return list<PickupNotificationsEMailNotification>
     */
    public function getEMailNotification(): array
    {
        return $this->eMailNotification;
    }
    /**
     * @param list<PickupNotificationsEMailNotification> $eMailNotification
     *
     * @return self
     */
    public function setEMailNotification(array $eMailNotification): self
    {
        $this->eMailNotification = $eMailNotification;
        return $this;
    }
    /**
     * Alternate email address to receive notifications regarding a failed email.
     *
     * @return string
     */
    public function getFailedEMail(): string
    {
        return $this->failedEMail;
    }
    /**
     * Alternate email address to receive notifications regarding a failed email.
     *
     * @param string $failedEMail
     *
     * @return self
     */
    public function setFailedEMail(string $failedEMail): self
    {
        $this->failedEMail = $failedEMail;
        return $this;
    }
}