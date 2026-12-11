<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExistingShipmentIDConfirmationNumber implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the type of unique pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @var ConfirmationNumberType
     */
    public ConfirmationNumberType $type;
    /**
     * The unique pickup confirmation number or BOLID value.
     * Required only for Shipment Updates.
     *
     * @var string
     */
    public string $value;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'value' => 'Value'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for the type of unique pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @return ConfirmationNumberType
     */
    public function getType(): ConfirmationNumberType
    {
        return $this->type;
    }
    /**
     * Container for the type of unique pickup confirmation number.
     * Required only for Shipment Updates.
     *
     * @param ConfirmationNumberType $type
     *
     * @return self
     */
    public function setType(ConfirmationNumberType $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * The unique pickup confirmation number or BOLID value.
     * Required only for Shipment Updates.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The unique pickup confirmation number or BOLID value.
     * Required only for Shipment Updates.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
}