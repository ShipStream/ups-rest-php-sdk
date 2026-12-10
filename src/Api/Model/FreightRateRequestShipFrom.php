<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestShipFrom implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The ship from location's name or company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var FreightRateShipFromAddress
     */
    public FreightRateShipFromAddress $address;
    /**
     * Contact name at the ship from location.
     *
     * @var string
     */
    public string $attentionName;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address', 'attentionName' => 'AttentionName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The ship from location's name or company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The ship from location's name or company name.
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
     * @return FreightRateShipFromAddress
     */
    public function getAddress(): FreightRateShipFromAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param FreightRateShipFromAddress $address
     *
     * @return self
     */
    public function setAddress(FreightRateShipFromAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Contact name at the ship from location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the ship from location.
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