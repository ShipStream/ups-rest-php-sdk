<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipShipmentShipmentServiceOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<ShipmentServiceOptionsEMailInformation>
     */
    public array $eMailInformation;
    /**
     * PickupOptions Container.
     *
     * @var FreightShipmentServiceOptionsPickupOptions
     */
    public FreightShipmentServiceOptionsPickupOptions $pickupOptions;
    /**
     * DeliveryOptions Container.
     *
     * @var FreightShipmentServiceOptionsDeliveryOptions
     */
    public FreightShipmentServiceOptionsDeliveryOptions $deliveryOptions;
    /**
     * OverSeasLeg Container.
     * Accessorial required when origin or destination is Hawaii, Alaska, and Puerto Rico.
     *
     * @var ShipmentServiceOptionsOverSeasLeg
     */
    public ShipmentServiceOptionsOverSeasLeg $overSeasLeg;
    /**
     * COD Container.
     *
     * @var FreightShipmentServiceOptionsCOD
     */
    public FreightShipmentServiceOptionsCOD $cOD;
    /**
     * DangerousGoods Container.
     *
     * @var FreightShipShipmentServiceOptionsDangerousGoods
     */
    public FreightShipShipmentServiceOptionsDangerousGoods $dangerousGoods;
    /**
     * SortingAndSegregating Container.
     *
     * @var ShipmentServiceOptionsSortingAndSegregating
     */
    public ShipmentServiceOptionsSortingAndSegregating $sortingAndSegregating;
    /**
     * DeclaredValue Container.
     *
     * @var ShipmentServiceOptionsDeclaredValue
     */
    public ShipmentServiceOptionsDeclaredValue $declaredValue;
    /**
     * ExcessDeclaredValue Container.
     *
     * @var ShipmentServiceOptionsExcessDeclaredValue
     */
    public ShipmentServiceOptionsExcessDeclaredValue $excessDeclaredValue;
    /**
     * HandlingCharge Container.
     *
     * @var ShipmentServiceOptionsHandlingCharge
     */
    public ShipmentServiceOptionsHandlingCharge $handlingCharge;
    /**
     * The presence of the tag FreezableProtectionIndicator indicates that the customs clearance is required.
     *
     * @var string
     */
    public string $freezableProtectionIndicator;
    /**
     * The presence of the tag ExtremeLengthIndicator indicates that the customs clearance is required.
     * It is recommended to provide 'LinearFeet' if this indicator is sent.
     *
     * @var string
     */
    public string $extremeLengthIndicator;
    /**
     * Dimensional length of the article(s), in 'feet'.
     * Numeric value greater than �0� (Zero) should be given in LinearFeet.
     * If Proper LinearFeet is not provided, accurate charge for extreme length articles might not be returned.
     * If linear feet �0� (Zero) or any non-numeric/invalid character is sent, accurate charge for extreme length articles might not be returned.
     * Ignored if ExtremeLengthIndicator is not present.
     *
     * @var string
     */
    public string $linearFeet;
    public function definedProperties(): array
    {
        return ['eMailInformation' => 'EMailInformation', 'pickupOptions' => 'PickupOptions', 'deliveryOptions' => 'DeliveryOptions', 'overSeasLeg' => 'OverSeasLeg', 'cOD' => 'COD', 'dangerousGoods' => 'DangerousGoods', 'sortingAndSegregating' => 'SortingAndSegregating', 'declaredValue' => 'DeclaredValue', 'excessDeclaredValue' => 'ExcessDeclaredValue', 'handlingCharge' => 'HandlingCharge', 'freezableProtectionIndicator' => 'FreezableProtectionIndicator', 'extremeLengthIndicator' => 'ExtremeLengthIndicator', 'linearFeet' => 'LinearFeet'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<ShipmentServiceOptionsEMailInformation>
     */
    public function getEMailInformation(): array
    {
        return $this->eMailInformation;
    }
    /**
     * @param list<ShipmentServiceOptionsEMailInformation> $eMailInformation
     *
     * @return self
     */
    public function setEMailInformation(array $eMailInformation): self
    {
        $this->eMailInformation = $eMailInformation;
        return $this;
    }
    /**
     * PickupOptions Container.
     *
     * @return FreightShipmentServiceOptionsPickupOptions
     */
    public function getPickupOptions(): FreightShipmentServiceOptionsPickupOptions
    {
        return $this->pickupOptions;
    }
    /**
     * PickupOptions Container.
     *
     * @param FreightShipmentServiceOptionsPickupOptions $pickupOptions
     *
     * @return self
     */
    public function setPickupOptions(FreightShipmentServiceOptionsPickupOptions $pickupOptions): self
    {
        $this->pickupOptions = $pickupOptions;
        return $this;
    }
    /**
     * DeliveryOptions Container.
     *
     * @return FreightShipmentServiceOptionsDeliveryOptions
     */
    public function getDeliveryOptions(): FreightShipmentServiceOptionsDeliveryOptions
    {
        return $this->deliveryOptions;
    }
    /**
     * DeliveryOptions Container.
     *
     * @param FreightShipmentServiceOptionsDeliveryOptions $deliveryOptions
     *
     * @return self
     */
    public function setDeliveryOptions(FreightShipmentServiceOptionsDeliveryOptions $deliveryOptions): self
    {
        $this->deliveryOptions = $deliveryOptions;
        return $this;
    }
    /**
     * OverSeasLeg Container.
     * Accessorial required when origin or destination is Hawaii, Alaska, and Puerto Rico.
     *
     * @return ShipmentServiceOptionsOverSeasLeg
     */
    public function getOverSeasLeg(): ShipmentServiceOptionsOverSeasLeg
    {
        return $this->overSeasLeg;
    }
    /**
     * OverSeasLeg Container.
     * Accessorial required when origin or destination is Hawaii, Alaska, and Puerto Rico.
     *
     * @param ShipmentServiceOptionsOverSeasLeg $overSeasLeg
     *
     * @return self
     */
    public function setOverSeasLeg(ShipmentServiceOptionsOverSeasLeg $overSeasLeg): self
    {
        $this->overSeasLeg = $overSeasLeg;
        return $this;
    }
    /**
     * COD Container.
     *
     * @return FreightShipmentServiceOptionsCOD
     */
    public function getCOD(): FreightShipmentServiceOptionsCOD
    {
        return $this->cOD;
    }
    /**
     * COD Container.
     *
     * @param FreightShipmentServiceOptionsCOD $cOD
     *
     * @return self
     */
    public function setCOD(FreightShipmentServiceOptionsCOD $cOD): self
    {
        $this->cOD = $cOD;
        return $this;
    }
    /**
     * DangerousGoods Container.
     *
     * @return FreightShipShipmentServiceOptionsDangerousGoods
     */
    public function getDangerousGoods(): FreightShipShipmentServiceOptionsDangerousGoods
    {
        return $this->dangerousGoods;
    }
    /**
     * DangerousGoods Container.
     *
     * @param FreightShipShipmentServiceOptionsDangerousGoods $dangerousGoods
     *
     * @return self
     */
    public function setDangerousGoods(FreightShipShipmentServiceOptionsDangerousGoods $dangerousGoods): self
    {
        $this->dangerousGoods = $dangerousGoods;
        return $this;
    }
    /**
     * SortingAndSegregating Container.
     *
     * @return ShipmentServiceOptionsSortingAndSegregating
     */
    public function getSortingAndSegregating(): ShipmentServiceOptionsSortingAndSegregating
    {
        return $this->sortingAndSegregating;
    }
    /**
     * SortingAndSegregating Container.
     *
     * @param ShipmentServiceOptionsSortingAndSegregating $sortingAndSegregating
     *
     * @return self
     */
    public function setSortingAndSegregating(ShipmentServiceOptionsSortingAndSegregating $sortingAndSegregating): self
    {
        $this->sortingAndSegregating = $sortingAndSegregating;
        return $this;
    }
    /**
     * DeclaredValue Container.
     *
     * @return ShipmentServiceOptionsDeclaredValue
     */
    public function getDeclaredValue(): ShipmentServiceOptionsDeclaredValue
    {
        return $this->declaredValue;
    }
    /**
     * DeclaredValue Container.
     *
     * @param ShipmentServiceOptionsDeclaredValue $declaredValue
     *
     * @return self
     */
    public function setDeclaredValue(ShipmentServiceOptionsDeclaredValue $declaredValue): self
    {
        $this->declaredValue = $declaredValue;
        return $this;
    }
    /**
     * ExcessDeclaredValue Container.
     *
     * @return ShipmentServiceOptionsExcessDeclaredValue
     */
    public function getExcessDeclaredValue(): ShipmentServiceOptionsExcessDeclaredValue
    {
        return $this->excessDeclaredValue;
    }
    /**
     * ExcessDeclaredValue Container.
     *
     * @param ShipmentServiceOptionsExcessDeclaredValue $excessDeclaredValue
     *
     * @return self
     */
    public function setExcessDeclaredValue(ShipmentServiceOptionsExcessDeclaredValue $excessDeclaredValue): self
    {
        $this->excessDeclaredValue = $excessDeclaredValue;
        return $this;
    }
    /**
     * HandlingCharge Container.
     *
     * @return ShipmentServiceOptionsHandlingCharge
     */
    public function getHandlingCharge(): ShipmentServiceOptionsHandlingCharge
    {
        return $this->handlingCharge;
    }
    /**
     * HandlingCharge Container.
     *
     * @param ShipmentServiceOptionsHandlingCharge $handlingCharge
     *
     * @return self
     */
    public function setHandlingCharge(ShipmentServiceOptionsHandlingCharge $handlingCharge): self
    {
        $this->handlingCharge = $handlingCharge;
        return $this;
    }
    /**
     * The presence of the tag FreezableProtectionIndicator indicates that the customs clearance is required.
     *
     * @return string
     */
    public function getFreezableProtectionIndicator(): string
    {
        return $this->freezableProtectionIndicator;
    }
    /**
     * The presence of the tag FreezableProtectionIndicator indicates that the customs clearance is required.
     *
     * @param string $freezableProtectionIndicator
     *
     * @return self
     */
    public function setFreezableProtectionIndicator(string $freezableProtectionIndicator): self
    {
        $this->freezableProtectionIndicator = $freezableProtectionIndicator;
        return $this;
    }
    /**
     * The presence of the tag ExtremeLengthIndicator indicates that the customs clearance is required.
     * It is recommended to provide 'LinearFeet' if this indicator is sent.
     *
     * @return string
     */
    public function getExtremeLengthIndicator(): string
    {
        return $this->extremeLengthIndicator;
    }
    /**
     * The presence of the tag ExtremeLengthIndicator indicates that the customs clearance is required.
     * It is recommended to provide 'LinearFeet' if this indicator is sent.
     *
     * @param string $extremeLengthIndicator
     *
     * @return self
     */
    public function setExtremeLengthIndicator(string $extremeLengthIndicator): self
    {
        $this->extremeLengthIndicator = $extremeLengthIndicator;
        return $this;
    }
    /**
     * Dimensional length of the article(s), in 'feet'.
     * Numeric value greater than �0� (Zero) should be given in LinearFeet.
     * If Proper LinearFeet is not provided, accurate charge for extreme length articles might not be returned.
     * If linear feet �0� (Zero) or any non-numeric/invalid character is sent, accurate charge for extreme length articles might not be returned.
     * Ignored if ExtremeLengthIndicator is not present.
     *
     * @return string
     */
    public function getLinearFeet(): string
    {
        return $this->linearFeet;
    }
    /**
     * Dimensional length of the article(s), in 'feet'.
     * Numeric value greater than �0� (Zero) should be given in LinearFeet.
     * If Proper LinearFeet is not provided, accurate charge for extreme length articles might not be returned.
     * If linear feet �0� (Zero) or any non-numeric/invalid character is sent, accurate charge for extreme length articles might not be returned.
     * Ignored if ExtremeLengthIndicator is not present.
     *
     * @param string $linearFeet
     *
     * @return self
     */
    public function setLinearFeet(string $linearFeet): self
    {
        $this->linearFeet = $linearFeet;
        return $this;
    }
}