<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRatePaymentInformationPayer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Payer's company name
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var PayerAddress
     */
    public PayerAddress $address;
    /**
     * Payer's six digit account number.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Contact name at the payer's location.
     *
     * @var string
     */
    public string $attentionName;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address', 'shipperNumber' => 'ShipperNumber', 'attentionName' => 'AttentionName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Payer's company name
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Payer's company name
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Address Container.
     *
     * @return PayerAddress
     */
    public function getAddress(): PayerAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param PayerAddress $address
     *
     * @return self
     */
    public function setAddress(PayerAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Payer's six digit account number.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Payer's six digit account number.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
    /**
     * Contact name at the payer's location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the payer's location.
     *
     * @param string $attentionName
     *
     * @return self
     */
    public function setAttentionName(string $attentionName): self
    {
        $this->attentionName = $attentionName;
        return $this;
    }
}