<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestPaymentInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Payer Container.
     *
     * @var FreightRatePaymentInformationPayer
     */
    public FreightRatePaymentInformationPayer $payer;
    /**
     * ShipmentBillingOption Container.
     *
     * @var PaymentInformationShipmentBillingOption
     */
    public PaymentInformationShipmentBillingOption $shipmentBillingOption;
    public function definedProperties(): array
    {
        return ['payer' => 'Payer', 'shipmentBillingOption' => 'ShipmentBillingOption'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Payer Container.
     *
     * @return FreightRatePaymentInformationPayer
     */
    public function getPayer(): FreightRatePaymentInformationPayer
    {
        return $this->payer;
    }
    /**
     * Payer Container.
     *
     * @param FreightRatePaymentInformationPayer $payer
     *
     * @return self
     */
    public function setPayer(FreightRatePaymentInformationPayer $payer): self
    {
        $this->payer = $payer;
        return $this;
    }
    /**
     * ShipmentBillingOption Container.
     *
     * @return PaymentInformationShipmentBillingOption
     */
    public function getShipmentBillingOption(): PaymentInformationShipmentBillingOption
    {
        return $this->shipmentBillingOption;
    }
    /**
     * ShipmentBillingOption Container.
     *
     * @param PaymentInformationShipmentBillingOption $shipmentBillingOption
     *
     * @return self
     */
    public function setShipmentBillingOption(PaymentInformationShipmentBillingOption $shipmentBillingOption): self
    {
        $this->shipmentBillingOption = $shipmentBillingOption;
        return $this;
    }
}