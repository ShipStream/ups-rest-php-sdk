<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestPOM implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Identifies the kind of number used to identify the Pickup Notifications for LTL shipment.
     * Must provide a POMNumber if the POMNumberType field is populated.
     *
     * @var string
     */
    public string $pOMNumber;
    /**
     * Identifies the type used to identify the Pickup Notifications for LTL shipments.  Must provide if POMNumber is populated.
     * For valid values, see POMNumberType Values in the Appendix.  The values must match a type defined, case sensitive.
     *
     * @var string
     */
    public string $pOMNumberType;
    /**
     * Container for pre-pickup notifications events
     *
     * @var POMPickupNotifications
     */
    public POMPickupNotifications $pickupNotifications;
    public function definedProperties(): array
    {
        return ['pOMNumber' => 'POMNumber', 'pOMNumberType' => 'POMNumberType', 'pickupNotifications' => 'PickupNotifications'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Identifies the kind of number used to identify the Pickup Notifications for LTL shipment.
     * Must provide a POMNumber if the POMNumberType field is populated.
     *
     * @return string
     */
    public function getPOMNumber(): string
    {
        return $this->pOMNumber;
    }
    /**
     * Identifies the kind of number used to identify the Pickup Notifications for LTL shipment.
     * Must provide a POMNumber if the POMNumberType field is populated.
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
     * Identifies the type used to identify the Pickup Notifications for LTL shipments.  Must provide if POMNumber is populated.
     * For valid values, see POMNumberType Values in the Appendix.  The values must match a type defined, case sensitive.
     *
     * @return string
     */
    public function getPOMNumberType(): string
    {
        return $this->pOMNumberType;
    }
    /**
     * Identifies the type used to identify the Pickup Notifications for LTL shipments.  Must provide if POMNumber is populated.
     * For valid values, see POMNumberType Values in the Appendix.  The values must match a type defined, case sensitive.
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
     * @return POMPickupNotifications
     */
    public function getPickupNotifications(): POMPickupNotifications
    {
        return $this->pickupNotifications;
    }
    /**
     * Container for pre-pickup notifications events
     *
     * @param POMPickupNotifications $pickupNotifications
     *
     * @return self
     */
    public function setPickupNotifications(POMPickupNotifications $pickupNotifications): self
    {
        $this->pickupNotifications = $pickupNotifications;
        return $this;
    }
}