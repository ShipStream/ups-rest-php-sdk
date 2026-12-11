<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentShipFrom implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Origin attention name or company name.  Length is not validated.
     *
     * @var string
     */
    public string $name;
    /**
     * Origin attention name.  Length is not validated.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Address Container.
     *
     * @var ShipFromAddress
     */
    public ShipFromAddress $address;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'attentionName' => 'AttentionName', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Origin attention name or company name.  Length is not validated.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Origin attention name or company name.  Length is not validated.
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
     * Origin attention name.  Length is not validated.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Origin attention name.  Length is not validated.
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
     * @return ShipFromAddress
     */
    public function getAddress(): ShipFromAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param ShipFromAddress $address
     *
     * @return self
     */
    public function setAddress(ShipFromAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}