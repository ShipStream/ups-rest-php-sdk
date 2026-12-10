<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AddressArtifactFormatAddressExtendedInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Allows for secondary address information such as a suite or apartment.
     *
     * @var string
     */
    public string $type;
    /**
     * The low number associated with an extended address.
     *
     * @var string
     */
    public string $low;
    /**
     * The high number associated with an extended address.
     *
     * @var string
     */
    public string $high;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'low' => 'Low', 'high' => 'High'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Allows for secondary address information such as a suite or apartment.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Allows for secondary address information such as a suite or apartment.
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
    /**
     * The low number associated with an extended address.
     *
     * @return string
     */
    public function getLow(): string
    {
        return $this->low;
    }
    /**
     * The low number associated with an extended address.
     *
     * @param string $low
     *
     * @return self
     */
    public function setLow(string $low): self
    {
        $this->low = $low;
        return $this;
    }
    /**
     * The high number associated with an extended address.
     *
     * @return string
     */
    public function getHigh(): string
    {
        return $this->high;
    }
    /**
     * The high number associated with an extended address.
     *
     * @param string $high
     *
     * @return self
     */
    public function setHigh(string $high): self
    {
        $this->high = $high;
        return $this;
    }
}