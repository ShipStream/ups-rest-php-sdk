<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DangerousGoodsPhone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Requester�s phone number.
     *
     * @var string
     */
    public string $number;
    /**
     * Requester�s phone extension.
     *
     * @var string
     */
    public string $extension;
    public function definedProperties(): array
    {
        return ['number' => 'Number', 'extension' => 'Extension'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Requester�s phone number.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * Requester�s phone number.
     *
     * @param string $number
     *
     * @return self
     */
    public function setNumber(string $number): self
    {
        $this->number = $number;
        return $this;
    }
    /**
     * Requester�s phone extension.
     *
     * @return string
     */
    public function getExtension(): string
    {
        return $this->extension;
    }
    /**
     * Requester�s phone extension.
     *
     * @param string $extension
     *
     * @return self
     */
    public function setExtension(string $extension): self
    {
        $this->extension = $extension;
        return $this;
    }
}