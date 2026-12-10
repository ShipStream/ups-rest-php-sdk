<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsPickupOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the tag LiftGatePickupRequiredIndicator indicates that the shipment requires a lift gate for pickup.
     *
     * @var string
     */
    public string $liftGateAtPickupIndicator;
    /**
     * The presence of the tag HoldForPickupIndicator indicates that the user opted to hold the shipment at UPS location for pickup.
     *
     * @var string
     */
    public string $holdForPickupIndicator;
    public function definedProperties(): array
    {
        return ['liftGateAtPickupIndicator' => 'LiftGateAtPickupIndicator', 'holdForPickupIndicator' => 'HoldForPickupIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the tag LiftGatePickupRequiredIndicator indicates that the shipment requires a lift gate for pickup.
     *
     * @return string
     */
    public function getLiftGateAtPickupIndicator(): string
    {
        return $this->liftGateAtPickupIndicator;
    }
    /**
     * The presence of the tag LiftGatePickupRequiredIndicator indicates that the shipment requires a lift gate for pickup.
     *
     * @param string $liftGateAtPickupIndicator
     *
     * @return self
     */
    public function setLiftGateAtPickupIndicator(string $liftGateAtPickupIndicator): self
    {
        $this->liftGateAtPickupIndicator = $liftGateAtPickupIndicator;
        return $this;
    }
    /**
     * The presence of the tag HoldForPickupIndicator indicates that the user opted to hold the shipment at UPS location for pickup.
     *
     * @return string
     */
    public function getHoldForPickupIndicator(): string
    {
        return $this->holdForPickupIndicator;
    }
    /**
     * The presence of the tag HoldForPickupIndicator indicates that the user opted to hold the shipment at UPS location for pickup.
     *
     * @param string $holdForPickupIndicator
     *
     * @return self
     */
    public function setHoldForPickupIndicator(string $holdForPickupIndicator): self
    {
        $this->holdForPickupIndicator = $holdForPickupIndicator;
        return $this;
    }
}