<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequestShipper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipper account information.
     * Must provide when choose to pay the pickup by shipper account number
     *
     * @var ShipperAccount
     */
    public ShipperAccount $account;
    /**
     * Container for Charge Card payment method  Required if Payment method is 03. Credit/Charge card payment is valid for US, CA, PR and GB origin pickups.
     *
     * @var ShipperChargeCard
     */
    public ShipperChargeCard $chargeCard;
    public function definedProperties(): array
    {
        return ['account' => 'Account', 'chargeCard' => 'ChargeCard'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Shipper account information.
     * Must provide when choose to pay the pickup by shipper account number
     *
     * @return ShipperAccount
     */
    public function getAccount(): ShipperAccount
    {
        return $this->account;
    }
    /**
     * Shipper account information.
     * Must provide when choose to pay the pickup by shipper account number
     *
     * @param ShipperAccount $account
     *
     * @return self
     */
    public function setAccount(ShipperAccount $account): self
    {
        $this->account = $account;
        return $this;
    }
    /**
     * Container for Charge Card payment method  Required if Payment method is 03. Credit/Charge card payment is valid for US, CA, PR and GB origin pickups.
     *
     * @return ShipperChargeCard
     */
    public function getChargeCard(): ShipperChargeCard
    {
        return $this->chargeCard;
    }
    /**
     * Container for Charge Card payment method  Required if Payment method is 03. Credit/Charge card payment is valid for US, CA, PR and GB origin pickups.
     *
     * @param ShipperChargeCard $chargeCard
     *
     * @return self
     */
    public function setChargeCard(ShipperChargeCard $chargeCard): self
    {
        $this->chargeCard = $chargeCard;
        return $this;
    }
}