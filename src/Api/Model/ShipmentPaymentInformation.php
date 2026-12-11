<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentPaymentInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<PaymentInformationShipmentCharge>
     */
    public array $shipmentCharge;
    /**
     * Split Duty VAT Indicator. The presence indicates the payer specified for Transportation Charges will pay transportation charges and any duties that apply to the shipment. The payer specified for Duties and Taxes will pay the VAT (Value-Added Tax) only.  This is an empty tag, any value inside is ignored. The payment method for Transportation charges must be UPS account. The UPS account must be a daily pickup account or an occasional account.
     *
     * @var string
     */
    public string $splitDutyVATIndicator;
    public function definedProperties(): array
    {
        return ['shipmentCharge' => 'ShipmentCharge', 'splitDutyVATIndicator' => 'SplitDutyVATIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<PaymentInformationShipmentCharge>
     */
    public function getShipmentCharge(): array
    {
        return $this->shipmentCharge;
    }
    /**
     * @param list<PaymentInformationShipmentCharge> $shipmentCharge
     *
     * @return self
     */
    public function setShipmentCharge(array $shipmentCharge): self
    {
        $this->shipmentCharge = $shipmentCharge;
        return $this;
    }
    /**
     * Split Duty VAT Indicator. The presence indicates the payer specified for Transportation Charges will pay transportation charges and any duties that apply to the shipment. The payer specified for Duties and Taxes will pay the VAT (Value-Added Tax) only.  This is an empty tag, any value inside is ignored. The payment method for Transportation charges must be UPS account. The UPS account must be a daily pickup account or an occasional account.
     *
     * @return string
     */
    public function getSplitDutyVATIndicator(): string
    {
        return $this->splitDutyVATIndicator;
    }
    /**
     * Split Duty VAT Indicator. The presence indicates the payer specified for Transportation Charges will pay transportation charges and any duties that apply to the shipment. The payer specified for Duties and Taxes will pay the VAT (Value-Added Tax) only.  This is an empty tag, any value inside is ignored. The payment method for Transportation charges must be UPS account. The UPS account must be a daily pickup account or an occasional account.
     *
     * @param string $splitDutyVATIndicator
     *
     * @return self
     */
    public function setSplitDutyVATIndicator(string $splitDutyVATIndicator): self
    {
        $this->splitDutyVATIndicator = $splitDutyVATIndicator;
        return $this;
    }
}