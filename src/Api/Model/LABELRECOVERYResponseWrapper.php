<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LABELRECOVERYResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response for the Label recovery request  Validates the date range and label being present. Also if the shipment is return or not
     *
     * @var LabelRecoveryResponse
     */
    public LabelRecoveryResponse $labelRecoveryResponse;
    public function definedProperties(): array
    {
        return ['labelRecoveryResponse' => 'LabelRecoveryResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response for the Label recovery request  Validates the date range and label being present. Also if the shipment is return or not
     *
     * @return LabelRecoveryResponse
     */
    public function getLabelRecoveryResponse(): LabelRecoveryResponse
    {
        return $this->labelRecoveryResponse;
    }
    /**
     * Response for the Label recovery request  Validates the date range and label being present. Also if the shipment is return or not
     *
     * @param LabelRecoveryResponse $labelRecoveryResponse
     *
     * @return self
     */
    public function setLabelRecoveryResponse(LabelRecoveryResponse $labelRecoveryResponse): self
    {
        $this->labelRecoveryResponse = $labelRecoveryResponse;
        return $this;
    }
}