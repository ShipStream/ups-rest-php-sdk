<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Destination attention name or company name.  Length is not validated.
     *
     * @var string
     */
    public string $name;
    /**
     * Destination attention name.  Length is not validated.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Address Container.
     *
     * @var ShipToAddress
     */
    public ShipToAddress $address;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Destination attention name or company name.  Length is not validated.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Destination attention name or company name.  Length is not validated.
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
     * Destination attention name.  Length is not validated.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Destination attention name.  Length is not validated.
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
     * Address Container.
     *
     * @return ShipToAddress
     */
    public function getAddress(): ShipToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param ShipToAddress $address
     *
     * @return self
     */
    public function setAddress(ShipToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}