<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentAlternateDeliveryAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Retail Location Name.
     *
     * @var string
     */
    public string $name;
    /**
     * Attention Name.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * UPS Access Point ID.
     *
     * @var string
     */
    public string $uPSAccessPointID;
    /**
     * Address Container.
     *
     * @var AlternateDeliveryAddressAddress
     */
    public AlternateDeliveryAddressAddress $address;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'uPSAccessPointID' => 'UPSAccessPointID', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Retail Location Name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Retail Location Name.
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
     * Attention Name.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Attention Name.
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
    /**
     * UPS Access Point ID.
     *
     * @return string
     */
    public function getUPSAccessPointID(): string
    {
        return $this->uPSAccessPointID;
    }
    /**
     * UPS Access Point ID.
     *
     * @param string $uPSAccessPointID
     *
     * @return self
     */
    public function setUPSAccessPointID(string $uPSAccessPointID): self
    {
        $this->uPSAccessPointID = $uPSAccessPointID;
        return $this;
    }
    /**
     * Address Container.
     *
     * @return AlternateDeliveryAddressAddress
     */
    public function getAddress(): AlternateDeliveryAddressAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param AlternateDeliveryAddressAddress $address
     *
     * @return self
     */
    public function setAddress(AlternateDeliveryAddressAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}