<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class GenericFailureNotification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Email address that failed when an attempt was made to send email to the customer
     *
     * @var string
     */
    public string $failedEmailAddress;
    /**
     * Failure notification code information describing code.
     *
     * @var FailureNotificationFailureNotificationCode
     */
    public FailureNotificationFailureNotificationCode $failureNotificationCode;
    public function definedProperties(): array
    {
        return ['failedEmailAddress' => 'FailedEmailAddress', 'failureNotificationCode' => 'FailureNotificationCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Email address that failed when an attempt was made to send email to the customer
     *
     * @return string
     */
    public function getFailedEmailAddress(): string
    {
        return $this->failedEmailAddress;
    }
    /**
     * Email address that failed when an attempt was made to send email to the customer
     *
     * @param string $failedEmailAddress
     *
     * @return self
     */
    public function setFailedEmailAddress(string $failedEmailAddress): self
    {
        $this->failedEmailAddress = $failedEmailAddress;
        return $this;
    }
    /**
     * Failure notification code information describing code.
     *
     * @return FailureNotificationFailureNotificationCode
     */
    public function getFailureNotificationCode(): FailureNotificationFailureNotificationCode
    {
        return $this->failureNotificationCode;
    }
    /**
     * Failure notification code information describing code.
     *
     * @param FailureNotificationFailureNotificationCode $failureNotificationCode
     *
     * @return self
     */
    public function setFailureNotificationCode(FailureNotificationFailureNotificationCode $failureNotificationCode): self
    {
        $this->failureNotificationCode = $failureNotificationCode;
        return $this;
    }
}