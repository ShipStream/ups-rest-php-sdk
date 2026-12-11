<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationResponseRateResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold Disclaimer message applicable to taxes and charges. Available only when tax information is requested.
     *
     * @var RateResultDisclaimer
     */
    public RateResultDisclaimer $disclaimer;
    /**
     * Indicates this pickup is rated as same-day or future-day pickup.
     * - SD = Same-day Pickup
     * - FD = Future-day Pickup
     *
     * @var string
     */
    public string $rateType;
    /**
     * IATA currency codes for the pickup charge. Such as USD
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RateResultChargeDetail>
     */
    public array $chargeDetail;
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     * 
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<RateResultTaxCharges>
     */
    public array $taxCharges;
    /**
     * The sum of all taxes.
     *
     * @var string
     */
    public string $totalTax;
    /**
     * The grand total of each charge and applied tax.
     *
     * @var string
     */
    public string $grandTotalOfAllCharge;
    /**
     * The grand total of each incented charge and applied tax. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @var string
     */
    public string $grandTotalOfAllIncentedCharge;
    /**
     * Total of charges before taxes. Only present when tax details requested in input.
     *
     * @var string
     */
    public string $preTaxTotalCharge;
    /**
     * Total of incented charges before taxes. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @var string
     */
    public string $preTaxTotalIncentedCharge;
    public function definedProperties(): array
    {
        return ['disclaimer' => 'Disclaimer', 'rateType' => 'RateType', 'currencyCode' => 'CurrencyCode', 'chargeDetail' => 'ChargeDetail', 'taxCharges' => 'TaxCharges', 'totalTax' => 'TotalTax', 'grandTotalOfAllCharge' => 'GrandTotalOfAllCharge', 'grandTotalOfAllIncentedCharge' => 'GrandTotalOfAllIncentedCharge', 'preTaxTotalCharge' => 'PreTaxTotalCharge', 'preTaxTotalIncentedCharge' => 'PreTaxTotalIncentedCharge'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold Disclaimer message applicable to taxes and charges. Available only when tax information is requested.
     *
     * @return RateResultDisclaimer
     */
    public function getDisclaimer(): RateResultDisclaimer
    {
        return $this->disclaimer;
    }
    /**
     * Container to hold Disclaimer message applicable to taxes and charges. Available only when tax information is requested.
     *
     * @param RateResultDisclaimer $disclaimer
     *
     * @return self
     */
    public function setDisclaimer(RateResultDisclaimer $disclaimer): self
    {
        $this->disclaimer = $disclaimer;
        return $this;
    }
    /**
     * Indicates this pickup is rated as same-day or future-day pickup.
     * - SD = Same-day Pickup
     * - FD = Future-day Pickup
     *
     * @return string
     */
    public function getRateType(): string
    {
        return $this->rateType;
    }
    /**
     * Indicates this pickup is rated as same-day or future-day pickup.
     * - SD = Same-day Pickup
     * - FD = Future-day Pickup
     *
     * @param string $rateType
     *
     * @return self
     */
    public function setRateType(string $rateType): self
    {
        $this->rateType = $rateType;
        return $this;
    }
    /**
     * IATA currency codes for the pickup charge. Such as USD
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * IATA currency codes for the pickup charge. Such as USD
     *
     * @param string $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(string $currencyCode): self
    {
        $this->currencyCode = $currencyCode;
        return $this;
    }
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RateResultChargeDetail>
     */
    public function getChargeDetail(): array
    {
        return $this->chargeDetail;
    }
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RateResultChargeDetail> $chargeDetail
     *
     * @return self
     */
    public function setChargeDetail(array $chargeDetail): self
    {
        $this->chargeDetail = $chargeDetail;
        return $this;
    }
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<RateResultTaxCharges>
     */
    public function getTaxCharges(): array
    {
        return $this->taxCharges;
    }
    /**
     * Container to hold taxes when, detailed taxes are request via RateTaxIndicator.
     *
     * **NOTE:** For versions >= v2403, this element will always be returned as an array. For requests using versions < v2403, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<RateResultTaxCharges> $taxCharges
     *
     * @return self
     */
    public function setTaxCharges(array $taxCharges): self
    {
        $this->taxCharges = $taxCharges;
        return $this;
    }
    /**
     * The sum of all taxes.
     *
     * @return string
     */
    public function getTotalTax(): string
    {
        return $this->totalTax;
    }
    /**
     * The sum of all taxes.
     *
     * @param string $totalTax
     *
     * @return self
     */
    public function setTotalTax(string $totalTax): self
    {
        $this->totalTax = $totalTax;
        return $this;
    }
    /**
     * The grand total of each charge and applied tax.
     *
     * @return string
     */
    public function getGrandTotalOfAllCharge(): string
    {
        return $this->grandTotalOfAllCharge;
    }
    /**
     * The grand total of each charge and applied tax.
     *
     * @param string $grandTotalOfAllCharge
     *
     * @return self
     */
    public function setGrandTotalOfAllCharge(string $grandTotalOfAllCharge): self
    {
        $this->grandTotalOfAllCharge = $grandTotalOfAllCharge;
        return $this;
    }
    /**
     * The grand total of each incented charge and applied tax. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @return string
     */
    public function getGrandTotalOfAllIncentedCharge(): string
    {
        return $this->grandTotalOfAllIncentedCharge;
    }
    /**
     * The grand total of each incented charge and applied tax. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @param string $grandTotalOfAllIncentedCharge
     *
     * @return self
     */
    public function setGrandTotalOfAllIncentedCharge(string $grandTotalOfAllIncentedCharge): self
    {
        $this->grandTotalOfAllIncentedCharge = $grandTotalOfAllIncentedCharge;
        return $this;
    }
    /**
     * Total of charges before taxes. Only present when tax details requested in input.
     *
     * @return string
     */
    public function getPreTaxTotalCharge(): string
    {
        return $this->preTaxTotalCharge;
    }
    /**
     * Total of charges before taxes. Only present when tax details requested in input.
     *
     * @param string $preTaxTotalCharge
     *
     * @return self
     */
    public function setPreTaxTotalCharge(string $preTaxTotalCharge): self
    {
        $this->preTaxTotalCharge = $preTaxTotalCharge;
        return $this;
    }
    /**
     * Total of incented charges before taxes. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @return string
     */
    public function getPreTaxTotalIncentedCharge(): string
    {
        return $this->preTaxTotalIncentedCharge;
    }
    /**
     * Total of incented charges before taxes. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @param string $preTaxTotalIncentedCharge
     *
     * @return self
     */
    public function setPreTaxTotalIncentedCharge(string $preTaxTotalIncentedCharge): self
    {
        $this->preTaxTotalIncentedCharge = $preTaxTotalIncentedCharge;
        return $this;
    }
}