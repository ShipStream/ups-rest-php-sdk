<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatePackagePackageServiceOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Delivery Confirmation Container. For a list of valid origin/destination countries or territories please refer to appendix.  DeliveryConfirmation and COD are mutually exclusive.
     *
     * @var RatePackageServiceOptionsDeliveryConfirmation
     */
    public RatePackageServiceOptionsDeliveryConfirmation $deliveryConfirmation;
    /**
     * Access Point COD indicates Package COD is requested for a shipment.  Valid only for "01 - Hold For Pickup At UPS Access Point" Shipment Indication type. Package Access Point COD is valid only for shipment without return service from US/PR to US/PR and CA to CA. Not valid with COD at package level.
     *
     * @var PackageServiceOptionsAccessPointCOD
     */
    public PackageServiceOptionsAccessPointCOD $accessPointCOD;
    /**
     * Container for COD.  Indicates COD is requested. Package level COD is available for shipment without return service from US/PR to US/PR, CA to CA, and CA to US. CA to US COD is not allowed for package Letter/ Envelope. COD is not valid for return service movements.
     *
     * @var PackageServiceOptionsCOD
     */
    public PackageServiceOptionsCOD $cOD;
    /**
     * Declared Value Container.
     *
     * @var RatePackageServiceOptionsDeclaredValue
     */
    public RatePackageServiceOptionsDeclaredValue $declaredValue;
    /**
     * Shipper Paid Declared Value Charge at Package level.   Valid for UPS World Wide Express Freight shipments.
     *
     * @var PackageServiceOptionsShipperDeclaredValue
     */
    public PackageServiceOptionsShipperDeclaredValue $shipperDeclaredValue;
    /**
     * The presence indicates that the package may be released by driver without a signature from the consignee.  Empty Tag. Only available for US50/PR to US50/PR packages without return service.
     *
     * @var string
     */
    public string $shipperReleaseIndicator;
    /**
     * Any value associated with this element will be ignored. If present, the package is rated for UPS Proactive Response and proactive package tracking.Contractual accessorial for health care companies to allow package monitoring throughout the UPS system.  Shippers account needs to have valid contract for UPS Proactive Response.
     *
     * @var string
     */
    public string $proactiveIndicator;
    /**
     * Presence/Absence Indicator. Any value is ignored. If present, indicates that the package contains an item that needs refrigeration.  Shippers account needs to have a valid contract for Refrigeration.
     *
     * @var string
     */
    public string $refrigerationIndicator;
    /**
     * Insurance Accesorial. Only one type of insurance can exist at a time on the shipment. Valid for UPS World Wide Express Freight shipments.
     *
     * @var PackageServiceOptionsInsurance
     */
    public PackageServiceOptionsInsurance $insurance;
    /**
     * The UPSPremiumCareIndicator indicates special handling is required for shipment having controlled substances.  Empty Tag means indicator is present.
     * 
     * Valid only for Canada to Canada movements.
     * 
     * Available for the following Return Services:
     * - Returns Exchange (available with a contract)
     * - Print Return Label
     * - Print and Mail
     * - Electronic Return Label
     * - Return Service Three Attempt
     * 
     * May be requested with following UPS services:
     * - UPS Express® Early
     * - UPS Express
     * - UPS Express Saver
     * - UPS Standard.
     * 
     * Not available for packages with the following:
     * - Delivery Confirmation - Signature Required
     * - Delivery Confirmation - Adult Signature Required.
     * 
     *
     * @var string
     */
    public string $uPSPremiumCareIndicator;
    /**
     * Container to hold HazMat information.  Applies only if SubVersion is greater than or equal to 1701.
     *
     * @var RatePackageServiceOptionsHazMat
     */
    public RatePackageServiceOptionsHazMat $hazMat;
    /**
     * Container to hold Dry Ice information.  Lane check will happen based on postal code/ city.
     *
     * @var RatePackageServiceOptionsDryIce
     */
    public RatePackageServiceOptionsDryIce $dryIce;
    public function definedProperties(): array
    {
        return ['deliveryConfirmation' => 'DeliveryConfirmation', 'accessPointCOD' => 'AccessPointCOD', 'cOD' => 'COD', 'declaredValue' => 'DeclaredValue', 'shipperDeclaredValue' => 'ShipperDeclaredValue', 'shipperReleaseIndicator' => 'ShipperReleaseIndicator', 'proactiveIndicator' => 'ProactiveIndicator', 'refrigerationIndicator' => 'RefrigerationIndicator', 'insurance' => 'Insurance', 'uPSPremiumCareIndicator' => 'UPSPremiumCareIndicator', 'hazMat' => 'HazMat', 'dryIce' => 'DryIce'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Delivery Confirmation Container. For a list of valid origin/destination countries or territories please refer to appendix.  DeliveryConfirmation and COD are mutually exclusive.
     *
     * @return RatePackageServiceOptionsDeliveryConfirmation
     */
    public function getDeliveryConfirmation(): RatePackageServiceOptionsDeliveryConfirmation
    {
        return $this->deliveryConfirmation;
    }
    /**
     * Delivery Confirmation Container. For a list of valid origin/destination countries or territories please refer to appendix.  DeliveryConfirmation and COD are mutually exclusive.
     *
     * @param RatePackageServiceOptionsDeliveryConfirmation $deliveryConfirmation
     *
     * @return self
     */
    public function setDeliveryConfirmation(RatePackageServiceOptionsDeliveryConfirmation $deliveryConfirmation): self
    {
        $this->deliveryConfirmation = $deliveryConfirmation;
        return $this;
    }
    /**
     * Access Point COD indicates Package COD is requested for a shipment.  Valid only for "01 - Hold For Pickup At UPS Access Point" Shipment Indication type. Package Access Point COD is valid only for shipment without return service from US/PR to US/PR and CA to CA. Not valid with COD at package level.
     *
     * @return PackageServiceOptionsAccessPointCOD
     */
    public function getAccessPointCOD(): PackageServiceOptionsAccessPointCOD
    {
        return $this->accessPointCOD;
    }
    /**
     * Access Point COD indicates Package COD is requested for a shipment.  Valid only for "01 - Hold For Pickup At UPS Access Point" Shipment Indication type. Package Access Point COD is valid only for shipment without return service from US/PR to US/PR and CA to CA. Not valid with COD at package level.
     *
     * @param PackageServiceOptionsAccessPointCOD $accessPointCOD
     *
     * @return self
     */
    public function setAccessPointCOD(PackageServiceOptionsAccessPointCOD $accessPointCOD): self
    {
        $this->accessPointCOD = $accessPointCOD;
        return $this;
    }
    /**
     * Container for COD.  Indicates COD is requested. Package level COD is available for shipment without return service from US/PR to US/PR, CA to CA, and CA to US. CA to US COD is not allowed for package Letter/ Envelope. COD is not valid for return service movements.
     *
     * @return PackageServiceOptionsCOD
     */
    public function getCOD(): PackageServiceOptionsCOD
    {
        return $this->cOD;
    }
    /**
     * Container for COD.  Indicates COD is requested. Package level COD is available for shipment without return service from US/PR to US/PR, CA to CA, and CA to US. CA to US COD is not allowed for package Letter/ Envelope. COD is not valid for return service movements.
     *
     * @param PackageServiceOptionsCOD $cOD
     *
     * @return self
     */
    public function setCOD(PackageServiceOptionsCOD $cOD): self
    {
        $this->cOD = $cOD;
        return $this;
    }
    /**
     * Declared Value Container.
     *
     * @return RatePackageServiceOptionsDeclaredValue
     */
    public function getDeclaredValue(): RatePackageServiceOptionsDeclaredValue
    {
        return $this->declaredValue;
    }
    /**
     * Declared Value Container.
     *
     * @param RatePackageServiceOptionsDeclaredValue $declaredValue
     *
     * @return self
     */
    public function setDeclaredValue(RatePackageServiceOptionsDeclaredValue $declaredValue): self
    {
        $this->declaredValue = $declaredValue;
        return $this;
    }
    /**
     * Shipper Paid Declared Value Charge at Package level.   Valid for UPS World Wide Express Freight shipments.
     *
     * @return PackageServiceOptionsShipperDeclaredValue
     */
    public function getShipperDeclaredValue(): PackageServiceOptionsShipperDeclaredValue
    {
        return $this->shipperDeclaredValue;
    }
    /**
     * Shipper Paid Declared Value Charge at Package level.   Valid for UPS World Wide Express Freight shipments.
     *
     * @param PackageServiceOptionsShipperDeclaredValue $shipperDeclaredValue
     *
     * @return self
     */
    public function setShipperDeclaredValue(PackageServiceOptionsShipperDeclaredValue $shipperDeclaredValue): self
    {
        $this->shipperDeclaredValue = $shipperDeclaredValue;
        return $this;
    }
    /**
     * The presence indicates that the package may be released by driver without a signature from the consignee.  Empty Tag. Only available for US50/PR to US50/PR packages without return service.
     *
     * @return string
     */
    public function getShipperReleaseIndicator(): string
    {
        return $this->shipperReleaseIndicator;
    }
    /**
     * The presence indicates that the package may be released by driver without a signature from the consignee.  Empty Tag. Only available for US50/PR to US50/PR packages without return service.
     *
     * @param string $shipperReleaseIndicator
     *
     * @return self
     */
    public function setShipperReleaseIndicator(string $shipperReleaseIndicator): self
    {
        $this->shipperReleaseIndicator = $shipperReleaseIndicator;
        return $this;
    }
    /**
     * Any value associated with this element will be ignored. If present, the package is rated for UPS Proactive Response and proactive package tracking.Contractual accessorial for health care companies to allow package monitoring throughout the UPS system.  Shippers account needs to have valid contract for UPS Proactive Response.
     *
     * @return string
     */
    public function getProactiveIndicator(): string
    {
        return $this->proactiveIndicator;
    }
    /**
     * Any value associated with this element will be ignored. If present, the package is rated for UPS Proactive Response and proactive package tracking.Contractual accessorial for health care companies to allow package monitoring throughout the UPS system.  Shippers account needs to have valid contract for UPS Proactive Response.
     *
     * @param string $proactiveIndicator
     *
     * @return self
     */
    public function setProactiveIndicator(string $proactiveIndicator): self
    {
        $this->proactiveIndicator = $proactiveIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. Any value is ignored. If present, indicates that the package contains an item that needs refrigeration.  Shippers account needs to have a valid contract for Refrigeration.
     *
     * @return string
     */
    public function getRefrigerationIndicator(): string
    {
        return $this->refrigerationIndicator;
    }
    /**
     * Presence/Absence Indicator. Any value is ignored. If present, indicates that the package contains an item that needs refrigeration.  Shippers account needs to have a valid contract for Refrigeration.
     *
     * @param string $refrigerationIndicator
     *
     * @return self
     */
    public function setRefrigerationIndicator(string $refrigerationIndicator): self
    {
        $this->refrigerationIndicator = $refrigerationIndicator;
        return $this;
    }
    /**
     * Insurance Accesorial. Only one type of insurance can exist at a time on the shipment. Valid for UPS World Wide Express Freight shipments.
     *
     * @return PackageServiceOptionsInsurance
     */
    public function getInsurance(): PackageServiceOptionsInsurance
    {
        return $this->insurance;
    }
    /**
     * Insurance Accesorial. Only one type of insurance can exist at a time on the shipment. Valid for UPS World Wide Express Freight shipments.
     *
     * @param PackageServiceOptionsInsurance $insurance
     *
     * @return self
     */
    public function setInsurance(PackageServiceOptionsInsurance $insurance): self
    {
        $this->insurance = $insurance;
        return $this;
    }
    /**
     * The UPSPremiumCareIndicator indicates special handling is required for shipment having controlled substances.  Empty Tag means indicator is present.
     *
     * Valid only for Canada to Canada movements.
     *
     * Available for the following Return Services:
     * - Returns Exchange (available with a contract)
     * - Print Return Label
     * - Print and Mail
     * - Electronic Return Label
     * - Return Service Three Attempt
     *
     * May be requested with following UPS services:
     * - UPS Express® Early
     * - UPS Express
     * - UPS Express Saver
     * - UPS Standard.
     *
     * Not available for packages with the following:
     * - Delivery Confirmation - Signature Required
     * - Delivery Confirmation - Adult Signature Required.
     *
     * @return string
     */
    public function getUPSPremiumCareIndicator(): string
    {
        return $this->uPSPremiumCareIndicator;
    }
    /**
     * The UPSPremiumCareIndicator indicates special handling is required for shipment having controlled substances.  Empty Tag means indicator is present.
     *
     * Valid only for Canada to Canada movements.
     *
     * Available for the following Return Services:
     * - Returns Exchange (available with a contract)
     * - Print Return Label
     * - Print and Mail
     * - Electronic Return Label
     * - Return Service Three Attempt
     *
     * May be requested with following UPS services:
     * - UPS Express® Early
     * - UPS Express
     * - UPS Express Saver
     * - UPS Standard.
     *
     * Not available for packages with the following:
     * - Delivery Confirmation - Signature Required
     * - Delivery Confirmation - Adult Signature Required.
     *
     * @param string $uPSPremiumCareIndicator
     *
     * @return self
     */
    public function setUPSPremiumCareIndicator(string $uPSPremiumCareIndicator): self
    {
        $this->uPSPremiumCareIndicator = $uPSPremiumCareIndicator;
        return $this;
    }
    /**
     * Container to hold HazMat information.  Applies only if SubVersion is greater than or equal to 1701.
     *
     * @return RatePackageServiceOptionsHazMat
     */
    public function getHazMat(): RatePackageServiceOptionsHazMat
    {
        return $this->hazMat;
    }
    /**
     * Container to hold HazMat information.  Applies only if SubVersion is greater than or equal to 1701.
     *
     * @param RatePackageServiceOptionsHazMat $hazMat
     *
     * @return self
     */
    public function setHazMat(RatePackageServiceOptionsHazMat $hazMat): self
    {
        $this->hazMat = $hazMat;
        return $this;
    }
    /**
     * Container to hold Dry Ice information.  Lane check will happen based on postal code/ city.
     *
     * @return RatePackageServiceOptionsDryIce
     */
    public function getDryIce(): RatePackageServiceOptionsDryIce
    {
        return $this->dryIce;
    }
    /**
     * Container to hold Dry Ice information.  Lane check will happen based on postal code/ city.
     *
     * @param RatePackageServiceOptionsDryIce $dryIce
     *
     * @return self
     */
    public function setDryIce(RatePackageServiceOptionsDryIce $dryIce): self
    {
        $this->dryIce = $dryIce;
        return $this;
    }
}