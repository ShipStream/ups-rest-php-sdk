<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsDeliveryConfirmation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Type of delivery confirmation.  Valid values:
     * 1 - Delivery Confirmation Signature Required
     * 2 - Delivery Confirmation Adult Signature Required. Valid for forward shipments only.
     *
     * @var string
     */
    public string $dCISType;
    /**
     * DCIS Number.
     *
     * @var string
     */
    public string $dCISNumber;
    public function definedProperties(): array
    {
        return ['dCISType' => 'DCISType', 'dCISNumber' => 'DCISNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Type of delivery confirmation.  Valid values:
     * 1 - Delivery Confirmation Signature Required
     * 2 - Delivery Confirmation Adult Signature Required. Valid for forward shipments only.
     *
     * @return string
     */
    public function getDCISType(): string
    {
        return $this->dCISType;
    }
    /**
     * Type of delivery confirmation.  Valid values:
     * 1 - Delivery Confirmation Signature Required
     * 2 - Delivery Confirmation Adult Signature Required. Valid for forward shipments only.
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
    /**
     * DCIS Number.
     *
     * @return string
     */
    public function getDCISNumber(): string
    {
        return $this->dCISNumber;
    }
    /**
     * DCIS Number.
     *
     * @param string $dCISNumber
     *
     * @return self
     */
    public function setDCISNumber(string $dCISNumber): self
    {
        $this->dCISNumber = $dCISNumber;
        return $this;
    }
}