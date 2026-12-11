<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsLabelDelivery implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the email message.
     *
     * @var LabelDeliveryEMail
     */
    public LabelDeliveryEMail $eMail;
    /**
     * Indicates the Label and Receipt URLs are to be returned in the XML response.
     *
     * @var string
     */
    public string $labelLinksIndicator;
    public function definedProperties(): array
    {
        return ['eMail' => 'EMail', 'labelLinksIndicator' => 'LabelLinksIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for the email message.
     *
     * @return LabelDeliveryEMail
     */
    public function getEMail(): LabelDeliveryEMail
    {
        return $this->eMail;
    }
    /**
     * Container for the email message.
     *
     * @param LabelDeliveryEMail $eMail
     *
     * @return self
     */
    public function setEMail(LabelDeliveryEMail $eMail): self
    {
        $this->eMail = $eMail;
        return $this;
    }
    /**
     * Indicates the Label and Receipt URLs are to be returned in the XML response.
     *
     * @return string
     */
    public function getLabelLinksIndicator(): string
    {
        return $this->labelLinksIndicator;
    }
    /**
     * Indicates the Label and Receipt URLs are to be returned in the XML response.
     *
     * @param string $labelLinksIndicator
     *
     * @return self
     */
    public function setLabelLinksIndicator(string $labelLinksIndicator): self
    {
        $this->labelLinksIndicator = $labelLinksIndicator;
        return $this;
    }
}