<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatePackageServiceOptionsDeliveryConfirmation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Type of delivery confirmation.  Valid values: 1 - Unsupported 2 - Delivery Confirmation Signature Required 3 - Delivery Confirmation Adult Signature Required
     *
     * @var string
     */
    public string $dCISType;
    public function definedProperties(): array
    {
        return ['dCISType' => 'DCISType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Type of delivery confirmation.  Valid values: 1 - Unsupported 2 - Delivery Confirmation Signature Required 3 - Delivery Confirmation Adult Signature Required
     *
     * @return string
     */
    public function getDCISType(): string
    {
        return $this->dCISType;
    }
    /**
     * Type of delivery confirmation.  Valid values: 1 - Unsupported 2 - Delivery Confirmation Signature Required 3 - Delivery Confirmation Adult Signature Required
     *
     * @param string $dCISType
     *
     * @return self
     */
    public function setDCISType(string $dCISType): self
    {
        $this->dCISType = $dCISType;
        return $this;
    }
}