<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageAddress implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The container which has the physical address.
     *
     * @var Address|null
     */
    public ?Address $address;
    /**
     * The specific name of an individual associated with the address segment.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Ship-to name.
     *
     * @var string
     */
    public string $name;
    /**
     * The type of address.
     *
     * @var string
     */
    public string $type;
    public function definedProperties(): array
    {
        return ['address' => 'address', 'attentionName' => 'attentionName', 'name' => 'name', 'type' => 'type'];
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
     * The specific name of an individual associated with the address segment.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * The specific name of an individual associated with the address segment.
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
     * Ship-to name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Ship-to name.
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
     * The type of address.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The type of address.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}