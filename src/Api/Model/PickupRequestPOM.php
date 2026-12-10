<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupRequestPOM implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * An identifier associated to the pickup request (may or may not be created by the user)
     *
     * @var string
     */
    public string $pOMNumber;
    /**
     * Identifies the kind of number used to identify the POM shipment.
     * For valid values, see POMNumberType Values in the Appendix.
     *
     * @var string
     */
    public string $pOMNumberType;
    /**
     * Container for pre-pickup notifications events
     *
     * @var FreightShipPOMPickupNotifications
     */
    public FreightShipPOMPickupNotifications $pickupNotifications;
    public function definedProperties(): array
    {
        return ['pOMNumber' => 'POMNumber', 'pOMNumberType' => 'POMNumberType', 'pickupNotifications' => 'PickupNotifications'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * An identifier associated to the pickup request (may or may not be created by the user)
     *
     * @return string
     */
    public function getPOMNumber(): string
    {
        return $this->pOMNumber;
    }
    /**
     * An identifier associated to the pickup request (may or may not be created by the user)
     *
     * @param string $pOMNumber
     *
     * @return self
     */
    public function setPOMNumber(string $pOMNumber): self
    {
        $this->pOMNumber = $pOMNumber;
        return $this;
    }
    /**
     * Identifies the kind of number used to identify the POM shipment.
     * For valid values, see POMNumberType Values in the Appendix.
     *
     * @return string
     */
    public function getPOMNumberType(): string
    {
        return $this->pOMNumberType;
    }
    /**
     * Identifies the kind of number used to identify the POM shipment.
     * For valid values, see POMNumberType Values in the Appendix.
     *
     * @param string $pOMNumberType
     *
     * @return self
     */
    public function setPOMNumberType(string $pOMNumberType): self
    {
        $this->pOMNumberType = $pOMNumberType;
        return $this;
    }
    /**
     * Container for pre-pickup notifications events
     *
     * @return FreightShipPOMPickupNotifications
     */
    public function getPickupNotifications(): FreightShipPOMPickupNotifications
    {
        return $this->pickupNotifications;
    }
    /**
     * Container for pre-pickup notifications events
     *
     * @param FreightShipPOMPickupNotifications $pickupNotifications
     *
     * @return self
     */
    public function setPickupNotifications(FreightShipPOMPickupNotifications $pickupNotifications): self
    {
        $this->pickupNotifications = $pickupNotifications;
        return $this;
    }
}