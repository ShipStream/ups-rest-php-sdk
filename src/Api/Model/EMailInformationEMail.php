<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class EMailInformationEMail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Email address where the notification is sent.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Contents of the email to be sent.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @var string
     */
    public string $eMailText;
    /**
     * The address where an undeliverable email message is sent if the email with the notification is undeliverable.
     *
     * @var string
     */
    public string $undeliverableEMailAddress;
    /**
     * Email subject line.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @var string
     */
    public string $subject;
    public function definedProperties(): array
    {
        return ['eMailAddress' => 'EMailAddress', 'eMailText' => 'EMailText', 'undeliverableEMailAddress' => 'UndeliverableEMailAddress', 'subject' => 'Subject'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Email address where the notification is sent.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Email address where the notification is sent.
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
     * Contents of the email to be sent.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @return string
     */
    public function getEMailText(): string
    {
        return $this->eMailText;
    }
    /**
     * Contents of the email to be sent.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @param string $eMailText
     *
     * @return self
     */
    public function setEMailText(string $eMailText): self
    {
        $this->eMailText = $eMailText;
        return $this;
    }
    /**
     * The address where an undeliverable email message is sent if the email with the notification is undeliverable.
     *
     * @return string
     */
    public function getUndeliverableEMailAddress(): string
    {
        return $this->undeliverableEMailAddress;
    }
    /**
     * The address where an undeliverable email message is sent if the email with the notification is undeliverable.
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
    /**
     * Email subject line.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @return string
     */
    public function getSubject(): string
    {
        return $this->subject;
    }
    /**
     * Email subject line.
     * Only used for BOL Email Types. Otherwise ignored.
     *
     * @param string $subject
     *
     * @return self
     */
    public function setSubject(string $subject): self
    {
        $this->subject = $subject;
        return $this;
    }
}