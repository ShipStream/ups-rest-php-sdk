<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateCODRemitTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The payee company name for the COD charges.
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var RemitToAddress
     */
    public RemitToAddress $address;
    /**
     * Payee contact name for the COD charges.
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
     * The payee company name for the COD charges.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The payee company name for the COD charges.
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
     * @return RemitToAddress
     */
    public function getAddress(): RemitToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param RemitToAddress $address
     *
     * @return self
     */
    public function setAddress(RemitToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Payee contact name for the COD charges.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Payee contact name for the COD charges.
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