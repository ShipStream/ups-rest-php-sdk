<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FRSShipmentDataTransportationCharges implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Gross Charges container. It indicates the shipment level gross Ground Freight Pricing transportation charges.
     *
     * @var TransportationChargesGrossCharge
     */
    public TransportationChargesGrossCharge $grossCharge;
    /**
     * Discount Amount container. It indicates the shipment level Ground Freight Pricing discount amount for transportation charges
     *
     * @var TransportationChargesDiscountAmount
     */
    public TransportationChargesDiscountAmount $discountAmount;
    /**
     * It indicates the shipment level discount percentage for transportation charges.
     *
     * @var string
     */
    public string $discountPercentage;
    /**
     * Net Charges container. It indicates the shipment level net Ground Freight Pricing transportation charges.
     *
     * @var TransportationChargesNetCharge
     */
    public TransportationChargesNetCharge $netCharge;
    public function definedProperties(): array
    {
        return ['grossCharge' => 'GrossCharge', 'discountAmount' => 'DiscountAmount', 'discountPercentage' => 'DiscountPercentage', 'netCharge' => 'NetCharge'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Gross Charges container. It indicates the shipment level gross Ground Freight Pricing transportation charges.
     *
     * @return TransportationChargesGrossCharge
     */
    public function getGrossCharge(): TransportationChargesGrossCharge
    {
        return $this->grossCharge;
    }
    /**
     * Gross Charges container. It indicates the shipment level gross Ground Freight Pricing transportation charges.
     *
     * @param TransportationChargesGrossCharge $grossCharge
     *
     * @return self
     */
    public function setGrossCharge(TransportationChargesGrossCharge $grossCharge): self
    {
        $this->grossCharge = $grossCharge;
        return $this;
    }
    /**
     * Discount Amount container. It indicates the shipment level Ground Freight Pricing discount amount for transportation charges
     *
     * @return TransportationChargesDiscountAmount
     */
    public function getDiscountAmount(): TransportationChargesDiscountAmount
    {
        return $this->discountAmount;
    }
    /**
     * Discount Amount container. It indicates the shipment level Ground Freight Pricing discount amount for transportation charges
     *
     * @param TransportationChargesDiscountAmount $discountAmount
     *
     * @return self
     */
    public function setDiscountAmount(TransportationChargesDiscountAmount $discountAmount): self
    {
        $this->discountAmount = $discountAmount;
        return $this;
    }
    /**
     * It indicates the shipment level discount percentage for transportation charges.
     *
     * @return string
     */
    public function getDiscountPercentage(): string
    {
        return $this->discountPercentage;
    }
    /**
     * It indicates the shipment level discount percentage for transportation charges.
     *
     * @param string $discountPercentage
     *
     * @return self
     */
    public function setDiscountPercentage(string $discountPercentage): self
    {
        $this->discountPercentage = $discountPercentage;
        return $this;
    }
    /**
     * Net Charges container. It indicates the shipment level net Ground Freight Pricing transportation charges.
     *
     * @return TransportationChargesNetCharge
     */
    public function getNetCharge(): TransportationChargesNetCharge
    {
        return $this->netCharge;
    }
    /**
     * Net Charges container. It indicates the shipment level net Ground Freight Pricing transportation charges.
     *
     * @param TransportationChargesNetCharge $netCharge
     *
     * @return self
     */
    public function setNetCharge(TransportationChargesNetCharge $netCharge): self
    {
        $this->netCharge = $netCharge;
        return $this;
    }
}