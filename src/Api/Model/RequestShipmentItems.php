<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RequestShipmentItems implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Commodity ID is used to associate tariffs with product in the output. Should be unique for each commodity in a request. It is an arbitrary string provided by the user of the API that will be returned with the Landed Cost Quote to indicate which commodity the tariffs apply to.
     *
     * @var string
     */
    public string $commodityId;
    /**
     * Specifies the gross weight of the commodity as any non-negative value.
     *
     * @var float
     */
    public float $grossWeight;
    /**
     * Specifies the units of the gross weight. Required if GrossWeight is used. If GrossWeight is not specified, this value must not be set to anything but null. Supported values: LB, KG
     *
     * @var string
     */
    public string $grossWeightUnit;
    /**
     * Specifies the price for each commodity unit in the settlement currency. The total price of the entire number of shipmentItems may not exceed 999999999999.99
     *
     * @var float
     */
    public float $priceEach;
    /**
     * Specifies the Currency Code used for commodity price. All commodities must have the same currency code.
     *
     * @var string
     */
    public string $commodityCurrencyCode;
    /**
     * Specifies the number of product units to be shipped. The total price of the entire number of shipmentItems may not exceed 999999999999.99, 1 or greater than 1
     *
     * @var int
     */
    public int $quantity;
    /**
     * Specifies unit of measure. Check UOM List in the Appendices section.
     *
     * @var string
     */
    public string $uOM;
    /**
     * Specifies a valid HS or HTS code for the shipment's destination or import country. This field is required if description is not provided.
     *
     * @var string
     */
    public string $hsCode;
    /**
     * This field is populated with description of the commodity. This field is required if hsCode is not provided.
     *
     * @var string
     */
    public string $description;
    /**
     * Country of Manufacture or origin.
     *
     * @var string
     */
    public string $originCountryCode;
    public function definedProperties(): array
    {
        return ['commodityId' => 'commodityId', 'grossWeight' => 'grossWeight', 'grossWeightUnit' => 'grossWeightUnit', 'priceEach' => 'priceEach', 'commodityCurrencyCode' => 'commodityCurrencyCode', 'quantity' => 'quantity', 'uOM' => 'UOM', 'hsCode' => 'hsCode', 'description' => 'description', 'originCountryCode' => 'originCountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Commodity ID is used to associate tariffs with product in the output. Should be unique for each commodity in a request. It is an arbitrary string provided by the user of the API that will be returned with the Landed Cost Quote to indicate which commodity the tariffs apply to.
     *
     * @return string
     */
    public function getCommodityId(): string
    {
        return $this->commodityId;
    }
    /**
     * Commodity ID is used to associate tariffs with product in the output. Should be unique for each commodity in a request. It is an arbitrary string provided by the user of the API that will be returned with the Landed Cost Quote to indicate which commodity the tariffs apply to.
     *
     * @param string $commodityId
     *
     * @return self
     */
    public function setCommodityId(string $commodityId): self
    {
        $this->commodityId = $commodityId;
        return $this;
    }
    /**
     * Specifies the gross weight of the commodity as any non-negative value.
     *
     * @return float
     */
    public function getGrossWeight(): float
    {
        return $this->grossWeight;
    }
    /**
     * Specifies the gross weight of the commodity as any non-negative value.
     *
     * @param float $grossWeight
     *
     * @return self
     */
    public function setGrossWeight(float $grossWeight): self
    {
        $this->grossWeight = $grossWeight;
        return $this;
    }
    /**
     * Specifies the units of the gross weight. Required if GrossWeight is used. If GrossWeight is not specified, this value must not be set to anything but null. Supported values: LB, KG
     *
     * @return string
     */
    public function getGrossWeightUnit(): string
    {
        return $this->grossWeightUnit;
    }
    /**
     * Specifies the units of the gross weight. Required if GrossWeight is used. If GrossWeight is not specified, this value must not be set to anything but null. Supported values: LB, KG
     *
     * @param string $grossWeightUnit
     *
     * @return self
     */
    public function setGrossWeightUnit(string $grossWeightUnit): self
    {
        $this->grossWeightUnit = $grossWeightUnit;
        return $this;
    }
    /**
     * Specifies the price for each commodity unit in the settlement currency. The total price of the entire number of shipmentItems may not exceed 999999999999.99
     *
     * @return float
     */
    public function getPriceEach(): float
    {
        return $this->priceEach;
    }
    /**
     * Specifies the price for each commodity unit in the settlement currency. The total price of the entire number of shipmentItems may not exceed 999999999999.99
     *
     * @param float $priceEach
     *
     * @return self
     */
    public function setPriceEach(float $priceEach): self
    {
        $this->priceEach = $priceEach;
        return $this;
    }
    /**
     * Specifies the Currency Code used for commodity price. All commodities must have the same currency code.
     *
     * @return string
     */
    public function getCommodityCurrencyCode(): string
    {
        return $this->commodityCurrencyCode;
    }
    /**
     * Specifies the Currency Code used for commodity price. All commodities must have the same currency code.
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
     * Specifies the number of product units to be shipped. The total price of the entire number of shipmentItems may not exceed 999999999999.99, 1 or greater than 1
     *
     * @return int
     */
    public function getQuantity(): int
    {
        return $this->quantity;
    }
    /**
     * Specifies the number of product units to be shipped. The total price of the entire number of shipmentItems may not exceed 999999999999.99, 1 or greater than 1
     *
     * @param int $quantity
     *
     * @return self
     */
    public function setQuantity(int $quantity): self
    {
        $this->quantity = $quantity;
        return $this;
    }
    /**
     * Specifies unit of measure. Check UOM List in the Appendices section.
     *
     * @return string
     */
    public function getUOM(): string
    {
        return $this->uOM;
    }
    /**
     * Specifies unit of measure. Check UOM List in the Appendices section.
     *
     * @param string $uOM
     *
     * @return self
     */
    public function setUOM(string $uOM): self
    {
        $this->uOM = $uOM;
        return $this;
    }
    /**
     * Specifies a valid HS or HTS code for the shipment's destination or import country. This field is required if description is not provided.
     *
     * @return string
     */
    public function getHsCode(): string
    {
        return $this->hsCode;
    }
    /**
     * Specifies a valid HS or HTS code for the shipment's destination or import country. This field is required if description is not provided.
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
     * This field is populated with description of the commodity. This field is required if hsCode is not provided.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * This field is populated with description of the commodity. This field is required if hsCode is not provided.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * Country of Manufacture or origin.
     *
     * @return string
     */
    public function getOriginCountryCode(): string
    {
        return $this->originCountryCode;
    }
    /**
     * Country of Manufacture or origin.
     *
     * @param string $originCountryCode
     *
     * @return self
     */
    public function setOriginCountryCode(string $originCountryCode): self
    {
        $this->originCountryCode = $originCountryCode;
        return $this;
    }
}