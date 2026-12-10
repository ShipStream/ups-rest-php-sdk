<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsNegotiatedRateCharges implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Itemized Charges are returned only when the Subversion element is present and greater than or equal to 1601.
     * 
     * Negotiated itemized charges are only returned for certain contract-only shipments as well as Worldwide Express Freight, Ground Freight Pricing, and Hazmat movements.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<NegotiatedRateChargesItemizedCharges>
     */
    public array $itemizedCharges;
    /**
     * TaxCharges container are returned only when TaxInformationIndicator is present in request. TaxCharges container contains Tax information for a given shipment.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<NegotiatedRateChargesTaxCharges>
     */
    public array $taxCharges;
    /**
     * Total charges container. Account Based Rates info. Total charges are only returned for ABR eligible shipper account/UserId combinations when the user includes the NegotiatedRatesIndicator in the request.
     *
     * @var NegotiatedRateChargesTotalCharge
     */
    public NegotiatedRateChargesTotalCharge $totalCharge;
    /**
     * TotalChargesWithTaxes container would be returned only if TaxInformationIndicator is present in request. TotalChargesWithTaxes contains total charges including total taxes applied to a shipment.
     *
     * @var NegotiatedRateChargesTotalChargesWithTaxes
     */
    public NegotiatedRateChargesTotalChargesWithTaxes $totalChargesWithTaxes;
    public function definedProperties(): array
    {
        return ['itemizedCharges' => 'ItemizedCharges', 'taxCharges' => 'TaxCharges', 'totalCharge' => 'TotalCharge', 'totalChargesWithTaxes' => 'TotalChargesWithTaxes'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Itemized Charges are returned only when the Subversion element is present and greater than or equal to 1601.
     *
     * Negotiated itemized charges are only returned for certain contract-only shipments as well as Worldwide Express Freight, Ground Freight Pricing, and Hazmat movements.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<NegotiatedRateChargesItemizedCharges>
     */
    public function getItemizedCharges(): array
    {
        return $this->itemizedCharges;
    }
    /**
     * Itemized Charges are returned only when the Subversion element is present and greater than or equal to 1601.
     *
     * Negotiated itemized charges are only returned for certain contract-only shipments as well as Worldwide Express Freight, Ground Freight Pricing, and Hazmat movements.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<NegotiatedRateChargesItemizedCharges> $itemizedCharges
     *
     * @return self
     */
    public function setItemizedCharges(array $itemizedCharges): self
    {
        $this->itemizedCharges = $itemizedCharges;
        return $this;
    }
    /**
     * TaxCharges container are returned only when TaxInformationIndicator is present in request. TaxCharges container contains Tax information for a given shipment.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<NegotiatedRateChargesTaxCharges>
     */
    public function getTaxCharges(): array
    {
        return $this->taxCharges;
    }
    /**
     * TaxCharges container are returned only when TaxInformationIndicator is present in request. TaxCharges container contains Tax information for a given shipment.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<NegotiatedRateChargesTaxCharges> $taxCharges
     *
     * @return self
     */
    public function setTaxCharges(array $taxCharges): self
    {
        $this->taxCharges = $taxCharges;
        return $this;
    }
    /**
     * Total charges container. Account Based Rates info. Total charges are only returned for ABR eligible shipper account/UserId combinations when the user includes the NegotiatedRatesIndicator in the request.
     *
     * @return NegotiatedRateChargesTotalCharge
     */
    public function getTotalCharge(): NegotiatedRateChargesTotalCharge
    {
        return $this->totalCharge;
    }
    /**
     * Total charges container. Account Based Rates info. Total charges are only returned for ABR eligible shipper account/UserId combinations when the user includes the NegotiatedRatesIndicator in the request.
     *
     * @param NegotiatedRateChargesTotalCharge $totalCharge
     *
     * @return self
     */
    public function setTotalCharge(NegotiatedRateChargesTotalCharge $totalCharge): self
    {
        $this->totalCharge = $totalCharge;
        return $this;
    }
    /**
     * TotalChargesWithTaxes container would be returned only if TaxInformationIndicator is present in request. TotalChargesWithTaxes contains total charges including total taxes applied to a shipment.
     *
     * @return NegotiatedRateChargesTotalChargesWithTaxes
     */
    public function getTotalChargesWithTaxes(): NegotiatedRateChargesTotalChargesWithTaxes
    {
        return $this->totalChargesWithTaxes;
    }
    /**
     * TotalChargesWithTaxes container would be returned only if TaxInformationIndicator is present in request. TotalChargesWithTaxes contains total charges including total taxes applied to a shipment.
     *
     * @param NegotiatedRateChargesTotalChargesWithTaxes $totalChargesWithTaxes
     *
     * @return self
     */
    public function setTotalChargesWithTaxes(NegotiatedRateChargesTotalChargesWithTaxes $totalChargesWithTaxes): self
    {
        $this->totalChargesWithTaxes = $totalChargesWithTaxes;
        return $this;
    }
}