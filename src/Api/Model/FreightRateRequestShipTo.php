<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateRequestShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Consignee's company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var FreightRateShipToAddress
     */
    public FreightRateShipToAddress $address;
    /**
     * Contact name at the consignee's location.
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
     * Consignee's company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Consignee's company name.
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
     * @return FreightRateShipToAddress
     */
    public function getAddress(): FreightRateShipToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param FreightRateShipToAddress $address
     *
     * @return self
     */
    public function setAddress(FreightRateShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Contact name at the consignee's location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the consignee's location.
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