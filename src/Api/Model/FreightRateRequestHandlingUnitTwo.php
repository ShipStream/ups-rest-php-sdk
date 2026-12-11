<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestHandlingUnitTwo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Quantity of the handling unit.
     *
     * @var string
     */
    public string $quantity;
    /**
     * HandlingUnit Type Container.
     *
     * @var HandlingUnitTwoType
     */
    public HandlingUnitTwoType $type;
    public function definedProperties(): array
    {
        return ['quantity' => 'Quantity', 'type' => 'Type'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Quantity of the handling unit.
     *
     * @return string
     */
    public function getQuantity(): string
    {
        return $this->quantity;
    }
    /**
     * Quantity of the handling unit.
     *
     * @param string $quantity
     *
     * @return self
     */
    public function setQuantity(string $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }
    /**
     * HandlingUnit Type Container.
     *
     * @return HandlingUnitTwoType
     */
    public function getType(): HandlingUnitTwoType
    {
        return $this->type;
    }
    /**
     * HandlingUnit Type Container.
     *
     * @param HandlingUnitTwoType $type
     *
     * @return self
     */
    public function setType(HandlingUnitTwoType $type): self
    {
        $this->type = $type;
        return $this;
    }
}