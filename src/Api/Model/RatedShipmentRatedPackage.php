<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatedShipmentRatedPackage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Base Service Charge Container.  These charges would be returned only when subversion is greater than or equal to 1701
     *
     * @var RatedPackageBaseServiceCharge
     */
    public RatedPackageBaseServiceCharge $baseServiceCharge;
    /**
     * Transportation Charges Container.
     *
     * @var RatedPackageTransportationCharges
     */
    public RatedPackageTransportationCharges $transportationCharges;
    /**
     * Service Options Charges Container.
     *
     * @var RatedPackageServiceOptionsCharges
     */
    public RatedPackageServiceOptionsCharges $serviceOptionsCharges;
    /**
     * Total Charges Container.
     *
     * @var RatedPackageTotalCharges
     */
    public RatedPackageTotalCharges $totalCharges;
    /**
     * The weight of the package in the rated Package.
     *
     * @var string
     */
    public string $weight;
    /**
     * Billing Weight Container.
     *
     * @var RatedPackageBillingWeight
     */
    public RatedPackageBillingWeight $billingWeight;
    /**
     * The container for Accessorial indicators. This information would be returned only if ItemizedChargesRequested was present during Rate request. This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Mid-day service request with Dry Ice or Oversize Pallet and SubVersion greater than or equal to 1707.  This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Middday Service.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RatedPackageAccessorial>
     */
    public array $accessorial;
    /**
     * Itemized Charges are returned only when the subversion element is present and greater than or equal to '1607'.  These charges would be returned only when subversion is greater than or equal to 1607.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RatedPackageItemizedCharges>
     */
    public array $itemizedCharges;
    /**
     * Negotiated Rates container.  These charges would be returned only when -1) subversion is greater than or equal to 16072) if negotiated rates were requested for GFP shipments and account number is eligible to receive negotiated rates.
     *
     * @var RatedPackageNegotiatedCharges
     */
    public RatedPackageNegotiatedCharges $negotiatedCharges;
    /**
     * SimpleRate will be returned if Simple Rate  present in request
     *
     * @var RatedPackageSimpleRate
     */
    public RatedPackageSimpleRate $simpleRate;
    /**
     * Container for returned Rate Modifier information. Applies only if SubVersion is 2205 or greater.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RatedPackageRateModifier>
     */
    public array $rateModifier;
    public function definedProperties(): array
    {
        return ['baseServiceCharge' => 'BaseServiceCharge', 'transportationCharges' => 'TransportationCharges', 'serviceOptionsCharges' => 'ServiceOptionsCharges', 'totalCharges' => 'TotalCharges', 'weight' => 'Weight', 'billingWeight' => 'BillingWeight', 'accessorial' => 'Accessorial', 'itemizedCharges' => 'ItemizedCharges', 'negotiatedCharges' => 'NegotiatedCharges', 'simpleRate' => 'SimpleRate', 'rateModifier' => 'RateModifier'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Base Service Charge Container.  These charges would be returned only when subversion is greater than or equal to 1701
     *
     * @return RatedPackageBaseServiceCharge
     */
    public function getBaseServiceCharge(): RatedPackageBaseServiceCharge
    {
        return $this->baseServiceCharge;
    }
    /**
     * Base Service Charge Container.  These charges would be returned only when subversion is greater than or equal to 1701
     *
     * @param RatedPackageBaseServiceCharge $baseServiceCharge
     *
     * @return self
     */
    public function setBaseServiceCharge(RatedPackageBaseServiceCharge $baseServiceCharge): self
    {
        $this->baseServiceCharge = $baseServiceCharge;
        return $this;
    }
    /**
     * Transportation Charges Container.
     *
     * @return RatedPackageTransportationCharges
     */
    public function getTransportationCharges(): RatedPackageTransportationCharges
    {
        return $this->transportationCharges;
    }
    /**
     * Transportation Charges Container.
     *
     * @param RatedPackageTransportationCharges $transportationCharges
     *
     * @return self
     */
    public function setTransportationCharges(RatedPackageTransportationCharges $transportationCharges): self
    {
        $this->transportationCharges = $transportationCharges;
        return $this;
    }
    /**
     * Service Options Charges Container.
     *
     * @return RatedPackageServiceOptionsCharges
     */
    public function getServiceOptionsCharges(): RatedPackageServiceOptionsCharges
    {
        return $this->serviceOptionsCharges;
    }
    /**
     * Service Options Charges Container.
     *
     * @param RatedPackageServiceOptionsCharges $serviceOptionsCharges
     *
     * @return self
     */
    public function setServiceOptionsCharges(RatedPackageServiceOptionsCharges $serviceOptionsCharges): self
    {
        $this->serviceOptionsCharges = $serviceOptionsCharges;
        return $this;
    }
    /**
     * Total Charges Container.
     *
     * @return RatedPackageTotalCharges
     */
    public function getTotalCharges(): RatedPackageTotalCharges
    {
        return $this->totalCharges;
    }
    /**
     * Total Charges Container.
     *
     * @param RatedPackageTotalCharges $totalCharges
     *
     * @return self
     */
    public function setTotalCharges(RatedPackageTotalCharges $totalCharges): self
    {
        $this->totalCharges = $totalCharges;
        return $this;
    }
    /**
     * The weight of the package in the rated Package.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * The weight of the package in the rated Package.
     *
     * @param string $weight
     *
     * @return self
     */
    public function setWeight(string $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
    /**
     * Billing Weight Container.
     *
     * @return RatedPackageBillingWeight
     */
    public function getBillingWeight(): RatedPackageBillingWeight
    {
        return $this->billingWeight;
    }
    /**
     * Billing Weight Container.
     *
     * @param RatedPackageBillingWeight $billingWeight
     *
     * @return self
     */
    public function setBillingWeight(RatedPackageBillingWeight $billingWeight): self
    {
        $this->billingWeight = $billingWeight;
        return $this;
    }
    /**
     * The container for Accessorial indicators. This information would be returned only if ItemizedChargesRequested was present during Rate request. This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Mid-day service request with Dry Ice or Oversize Pallet and SubVersion greater than or equal to 1707.  This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Middday Service.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RatedPackageAccessorial>
     */
    public function getAccessorial(): array
    {
        return $this->accessorial;
    }
    /**
     * The container for Accessorial indicators. This information would be returned only if ItemizedChargesRequested was present during Rate request. This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Mid-day service request with Dry Ice or Oversize Pallet and SubVersion greater than or equal to 1707.  This is valid only for UPS Worldwide Express Freight and UPS Worldwide Express Freight Middday Service.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RatedPackageAccessorial> $accessorial
     *
     * @return self
     */
    public function setAccessorial(array $accessorial): self
    {
        $this->accessorial = $accessorial;
        return $this;
    }
    /**
     * Itemized Charges are returned only when the subversion element is present and greater than or equal to '1607'.  These charges would be returned only when subversion is greater than or equal to 1607.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RatedPackageItemizedCharges>
     */
    public function getItemizedCharges(): array
    {
        return $this->itemizedCharges;
    }
    /**
     * Itemized Charges are returned only when the subversion element is present and greater than or equal to '1607'.  These charges would be returned only when subversion is greater than or equal to 1607.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RatedPackageItemizedCharges> $itemizedCharges
     *
     * @return self
     */
    public function setItemizedCharges(array $itemizedCharges): self
    {
        $this->itemizedCharges = $itemizedCharges;
        return $this;
    }
    /**
     * Negotiated Rates container.  These charges would be returned only when -1) subversion is greater than or equal to 16072) if negotiated rates were requested for GFP shipments and account number is eligible to receive negotiated rates.
     *
     * @return RatedPackageNegotiatedCharges
     */
    public function getNegotiatedCharges(): RatedPackageNegotiatedCharges
    {
        return $this->negotiatedCharges;
    }
    /**
     * Negotiated Rates container.  These charges would be returned only when -1) subversion is greater than or equal to 16072) if negotiated rates were requested for GFP shipments and account number is eligible to receive negotiated rates.
     *
     * @param RatedPackageNegotiatedCharges $negotiatedCharges
     *
     * @return self
     */
    public function setNegotiatedCharges(RatedPackageNegotiatedCharges $negotiatedCharges): self
    {
        $this->negotiatedCharges = $negotiatedCharges;
        return $this;
    }
    /**
     * SimpleRate will be returned if Simple Rate  present in request
     *
     * @return RatedPackageSimpleRate
     */
    public function getSimpleRate(): RatedPackageSimpleRate
    {
        return $this->simpleRate;
    }
    /**
     * SimpleRate will be returned if Simple Rate  present in request
     *
     * @param RatedPackageSimpleRate $simpleRate
     *
     * @return self
     */
    public function setSimpleRate(RatedPackageSimpleRate $simpleRate): self
    {
        $this->simpleRate = $simpleRate;
        return $this;
    }
    /**
     * Container for returned Rate Modifier information. Applies only if SubVersion is 2205 or greater.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RatedPackageRateModifier>
     */
    public function getRateModifier(): array
    {
        return $this->rateModifier;
    }
    /**
     * Container for returned Rate Modifier information. Applies only if SubVersion is 2205 or greater.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RatedPackageRateModifier> $rateModifier
     *
     * @return self
     */
    public function setRateModifier(array $rateModifier): self
    {
        $this->rateModifier = $rateModifier;
        return $this;
    }
}