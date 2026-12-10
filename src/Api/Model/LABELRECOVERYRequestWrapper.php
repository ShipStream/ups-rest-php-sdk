<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LABELRECOVERYRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Request for obtaining the Label for the return shipment.
     *
     * @var LabelRecoveryRequest
     */
    public LabelRecoveryRequest $labelRecoveryRequest;
    public function definedProperties(): array
    {
        return ['labelRecoveryRequest' => 'LabelRecoveryRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Request for obtaining the Label for the return shipment.
     *
     * @return LabelRecoveryRequest
     */
    public function getLabelRecoveryRequest(): LabelRecoveryRequest
    {
        return $this->labelRecoveryRequest;
    }
    /**
     * Request for obtaining the Label for the return shipment.
     *
     * @param LabelRecoveryRequest $labelRecoveryRequest
     *
     * @return self
     */
    public function setLabelRecoveryRequest(LabelRecoveryRequest $labelRecoveryRequest): self
    {
        $this->labelRecoveryRequest = $labelRecoveryRequest;
        return $this;
    }
}