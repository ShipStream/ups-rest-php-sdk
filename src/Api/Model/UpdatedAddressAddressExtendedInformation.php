<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UpdatedAddressAddressExtendedInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Allows for secondary address information such as s suite or apartment. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $type;
    /**
     * The lower limit associated with the extended address type. It will be returned if there is any update due to exception.
     *
     * @var string
     */
    public string $low;
    /**
     * The higher limit associated with the extended address type. It will be returned if there is any update due to exception.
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
     * Allows for secondary address information such as s suite or apartment. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * Allows for secondary address information such as s suite or apartment. It will be returned if there is any update due to exception.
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
     * The lower limit associated with the extended address type. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getLow(): string
    {
        return $this->low;
    }
    /**
     * The lower limit associated with the extended address type. It will be returned if there is any update due to exception.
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
     * The higher limit associated with the extended address type. It will be returned if there is any update due to exception.
     *
     * @return string
     */
    public function getHigh(): string
    {
        return $this->high;
    }
    /**
     * The higher limit associated with the extended address type. It will be returned if there is any update due to exception.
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