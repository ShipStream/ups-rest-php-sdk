<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ResponseShipmentItems implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Specifies the commodity ID.
     *
     * @var string
     */
    public string $commodityID;
    /**
     * Specifies the HTS code of the commodity.
     *
     * @var string
     */
    public string $hsCode;
    /**
     * Duty amount for this commodity.
     *
     * @var float
     */
    public float $commodityDuty;
    /**
     * Total tax and other fees for this commodity (excluding commodity duty and VAT).
     *
     * @var float
     */
    public float $totalCommodityTaxAndFee;
    /**
     * VAT amount for this commodity.
     *
     * @var float
     */
    public float $commodityVAT;
    /**
     * Sum of commodity duty, VAT, tax, and other fees for this commodity.
     *
     * @var float
     */
    public float $totalCommodityDutyAndTax;
    /**
     * Specifies the currency code used for commodity's price.
     *
     * @var string
     */
    public string $commodityCurrencyCode;
    /**
     * True/False. Indicates if Landed Cost can successful calculated for this commodity.
     *
     * @var bool
     */
    public bool $isCalculable;
    public function definedProperties(): array
    {
        return ['commodityID' => 'commodityID', 'hsCode' => 'hsCode', 'commodityDuty' => 'commodityDuty', 'totalCommodityTaxAndFee' => 'totalCommodityTaxAndFee', 'commodityVAT' => 'commodityVAT', 'totalCommodityDutyAndTax' => 'totalCommodityDutyAndTax', 'commodityCurrencyCode' => 'commodityCurrencyCode', 'isCalculable' => 'isCalculable'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Specifies the commodity ID.
     *
     * @return string
     */
    public function getCommodityID(): string
    {
        return $this->commodityID;
    }
    /**
     * Specifies the commodity ID.
     *
     * @param string $commodityID
     *
     * @return self
     */
    public function setCommodityID(string $commodityID): self
    {
        $this->commodityID = $commodityID;
        return $this;
    }
    /**
     * Specifies the HTS code of the commodity.
     *
     * @return string
     */
    public function getHsCode(): string
    {
        return $this->hsCode;
    }
    /**
     * Specifies the HTS code of the commodity.
     *
     * @param string $hsCode
     *
     * @return self
     */
    public function setHsCode(string $hsCode): self
    {
        $this->hsCode = $hsCode;
        return $this;
    }
    /**
     * Duty amount for this commodity.
     *
     * @return float
     */
    public function getCommodityDuty(): float
    {
        return $this->commodityDuty;
    }
    /**
     * Duty amount for this commodity.
     *
     * @param float $commodityDuty
     *
     * @return self
     */
    public function setCommodityDuty(float $commodityDuty): self
    {
        $this->commodityDuty = $commodityDuty;
        return $this;
    }
    /**
     * Total tax and other fees for this commodity (excluding commodity duty and VAT).
     *
     * @return float
     */
    public function getTotalCommodityTaxAndFee(): float
    {
        return $this->totalCommodityTaxAndFee;
    }
    /**
     * Total tax and other fees for this commodity (excluding commodity duty and VAT).
     *
     * @param float $totalCommodityTaxAndFee
     *
     * @return self
     */
    public function setTotalCommodityTaxAndFee(float $totalCommodityTaxAndFee): self
    {
        $this->totalCommodityTaxAndFee = $totalCommodityTaxAndFee;
        return $this;
    }
    /**
     * VAT amount for this commodity.
     *
     * @return float
     */
    public function getCommodityVAT(): float
    {
        return $this->commodityVAT;
    }
    /**
     * VAT amount for this commodity.
     *
     * @param float $commodityVAT
     *
     * @return self
     */
    public function setCommodityVAT(float $commodityVAT): self
    {
        $this->commodityVAT = $commodityVAT;
        return $this;
    }
    /**
     * Sum of commodity duty, VAT, tax, and other fees for this commodity.
     *
     * @return float
     */
    public function getTotalCommodityDutyAndTax(): float
    {
        return $this->totalCommodityDutyAndTax;
    }
    /**
     * Sum of commodity duty, VAT, tax, and other fees for this commodity.
     *
     * @param float $totalCommodityDutyAndTax
     *
     * @return self
     */
    public function setTotalCommodityDutyAndTax(float $totalCommodityDutyAndTax): self
    {
        $this->totalCommodityDutyAndTax = $totalCommodityDutyAndTax;
        return $this;
    }
    /**
     * Specifies the currency code used for commodity's price.
     *
     * @return string
     */
    public function getCommodityCurrencyCode(): string
    {
        return $this->commodityCurrencyCode;
    }
    /**
     * Specifies the currency code used for commodity's price.
     *
     * @param string $commodityCurrencyCode
     *
     * @return self
     */
    public function setCommodityCurrencyCode(string $commodityCurrencyCode): self
    {
        $this->commodityCurrencyCode = $commodityCurrencyCode;
        return $this;
    }
    /**
     * True/False. Indicates if Landed Cost can successful calculated for this commodity.
     *
     * @return bool
     */
    public function getIsCalculable(): bool
    {
        return $this->isCalculable;
    }
    /**
     * True/False. Indicates if Landed Cost can successful calculated for this commodity.
     *
     * @param bool $isCalculable
     *
     * @return self
     */
    public function setIsCalculable(bool $isCalculable): self
    {
        $this->isCalculable = $isCalculable;
        return $this;
    }
}