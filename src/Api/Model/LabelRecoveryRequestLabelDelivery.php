<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryRequestLabelDelivery implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates the Label Recovery and Receipt Recovery URL links are to be returned in the XML Response. Valid for following shipment -
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
     *
     * @var string
     */
    public string $labelLinkIndicator;
    /**
     * Not Used. If this tag is present, resend the Label Delivery notification email.
     *
     * @var string
     */
    public string $resendEMailIndicator;
    public function definedProperties(): array
    {
        return ['labelLinkIndicator' => 'LabelLinkIndicator', 'resendEMailIndicator' => 'ResendEMailIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates the Label Recovery and Receipt Recovery URL links are to be returned in the XML Response. Valid for following shipment -
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
     *
     * @return string
     */
    public function getLabelLinkIndicator(): string
    {
        return $this->labelLinkIndicator;
    }
    /**
     * Indicates the Label Recovery and Receipt Recovery URL links are to be returned in the XML Response. Valid for following shipment -
     * Print/Electronic Return Label
     * Print/Electronic Import Control Label
     * Forward shipment except for Mail Innovations Forward
     *
     * @param string $labelLinkIndicator
     *
     * @return self
     */
    public function setLabelLinkIndicator(string $labelLinkIndicator): self
    {
        $this->labelLinkIndicator = $labelLinkIndicator;
        return $this;
    }
    /**
     * Not Used. If this tag is present, resend the Label Delivery notification email.
     *
     * @return string
     */
    public function getResendEMailIndicator(): string
    {
        return $this->resendEMailIndicator;
    }
    /**
     * Not Used. If this tag is present, resend the Label Delivery notification email.
     *
     * @param string $resendEMailIndicator
     *
     * @return self
     */
    public function setResendEMailIndicator(string $resendEMailIndicator): self
    {
        $this->resendEMailIndicator = $resendEMailIndicator;
        return $this;
    }
}