<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class BrokerageFeeItems implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Brokerage charge name for this shipment. Possible Values:
     * 1. Entry Preparation Fee
     * 2. Disbursement Fee
     * 3. Additional Line Fee
     *
     * @var string
     */
    public string $chargeName;
    /**
     * Fee amount for the brokerage charges.
     *
     * @var float
     */
    public float $chargeAmount;
    public function definedProperties(): array
    {
        return ['chargeName' => 'chargeName', 'chargeAmount' => 'chargeAmount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Brokerage charge name for this shipment. Possible Values:
     * 1. Entry Preparation Fee
     * 2. Disbursement Fee
     * 3. Additional Line Fee
     *
     * @return string
     */
    public function getChargeName(): string
    {
        return $this->chargeName;
    }
    /**
     * Brokerage charge name for this shipment. Possible Values:
     * 1. Entry Preparation Fee
     * 2. Disbursement Fee
     * 3. Additional Line Fee
     *
     * @param string $chargeName
     *
     * @return self
     */
    public function setChargeName(string $chargeName): self
    {
        $this->chargeName = $chargeName;
        return $this;
    }
    /**
     * Fee amount for the brokerage charges.
     *
     * @return float
     */
    public function getChargeAmount(): float
    {
        return $this->chargeAmount;
    }
    /**
     * Fee amount for the brokerage charges.
     *
     * @param float $chargeAmount
     *
     * @return self
     */
    public function setChargeAmount(float $chargeAmount): self
    {
        $this->chargeAmount = $chargeAmount;
        return $this;
    }
}