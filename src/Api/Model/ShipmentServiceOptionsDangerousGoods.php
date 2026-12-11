<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsDangerousGoods implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The contact name for question re: Dangerous Goods.
     *
     * @var string
     */
    public string $name;
    /**
     * Phone Container.
     *
     * @var DangerousGoodsPhone
     */
    public DangerousGoodsPhone $phone;
    /**
     * TransportationMode Container.
     *
     * @var DangerousGoodsTransportationMode
     */
    public DangerousGoodsTransportationMode $transportationMode;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'phone' => 'Phone', 'transportationMode' => 'TransportationMode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The contact name for question re: Dangerous Goods.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The contact name for question re: Dangerous Goods.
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
     * Phone Container.
     *
     * @return DangerousGoodsPhone
     */
    public function getPhone(): DangerousGoodsPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container.
     *
     * @param DangerousGoodsPhone $phone
     *
     * @return self
     */
    public function setPhone(DangerousGoodsPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * TransportationMode Container.
     *
     * @return DangerousGoodsTransportationMode
     */
    public function getTransportationMode(): DangerousGoodsTransportationMode
    {
        return $this->transportationMode;
    }
    /**
     * TransportationMode Container.
     *
     * @param DangerousGoodsTransportationMode $transportationMode
     *
     * @return self
     */
    public function setTransportationMode(DangerousGoodsTransportationMode $transportationMode): self
    {
        $this->transportationMode = $transportationMode;
        return $this;
    }
}