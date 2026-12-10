<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Location implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The container which has the physical address.
     *
     * @var Address|null
     */
    public ?Address $address;
    /**
     * Site Location Indicator Code (SLIC)
     *
     * @var string
     */
    public string $slic;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'slic' => 'slic'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The container which has the physical address.
     *
     * @return Address|null
     */
    public function getAddress(): ?Address
    {
        return $this->address ?? null;
    }
    /**
     * The container which has the physical address.
     *
     * @param Address|null $address
     *
     * @return self
     */
    public function setAddress(?Address $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Site Location Indicator Code (SLIC)
     *
     * @return string
     */
    public function getSlic(): string
    {
        return $this->slic;
    }
    /**
     * Site Location Indicator Code (SLIC)
     *
     * @param string $slic
     *
     * @return self
     */
    public function setSlic(string $slic): self
    {
        $this->slic = $slic;
        return $this;
    }
}