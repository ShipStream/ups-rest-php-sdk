<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsDeliveryOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The presence of the tag LiftGateAtDeliveryIndicator indicates that the shipment requires a lift gate for delivery.
     *
     * @var string
     */
    public string $liftGateAtDeliveryIndicator;
    /**
     * The presence of the tag DropOffAtUPSFacilityIndicator indicates the package will be dropped at a UPS facility for shipment.
     *
     * @var string
     */
    public string $dropOffAtUPSFacilityIndicator;
    public function definedProperties(): array
    {
        return ['liftGateAtDeliveryIndicator' => 'LiftGateAtDeliveryIndicator', 'dropOffAtUPSFacilityIndicator' => 'DropOffAtUPSFacilityIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The presence of the tag LiftGateAtDeliveryIndicator indicates that the shipment requires a lift gate for delivery.
     *
     * @return string
     */
    public function getLiftGateAtDeliveryIndicator(): string
    {
        return $this->liftGateAtDeliveryIndicator;
    }
    /**
     * The presence of the tag LiftGateAtDeliveryIndicator indicates that the shipment requires a lift gate for delivery.
     *
     * @param string $liftGateAtDeliveryIndicator
     *
     * @return self
     */
    public function setLiftGateAtDeliveryIndicator(string $liftGateAtDeliveryIndicator): self
    {
        $this->liftGateAtDeliveryIndicator = $liftGateAtDeliveryIndicator;
        return $this;
    }
    /**
     * The presence of the tag DropOffAtUPSFacilityIndicator indicates the package will be dropped at a UPS facility for shipment.
     *
     * @return string
     */
    public function getDropOffAtUPSFacilityIndicator(): string
    {
        return $this->dropOffAtUPSFacilityIndicator;
    }
    /**
     * The presence of the tag DropOffAtUPSFacilityIndicator indicates the package will be dropped at a UPS facility for shipment.
     *
     * @param string $dropOffAtUPSFacilityIndicator
     *
     * @return self
     */
    public function setDropOffAtUPSFacilityIndicator(string $dropOffAtUPSFacilityIndicator): self
    {
        $this->dropOffAtUPSFacilityIndicator = $dropOffAtUPSFacilityIndicator;
        return $this;
    }
}