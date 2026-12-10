<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShippingAvailabilityUnavailableReason implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for shipping unavailability. Code for DCR/DCO unavailability.
     * 
     * Valid values:
     * - 01 - Temporarily Unavailable
     * - 02 - Location Full
     * - 03 - Unavailable
     * - 04 - Weather
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description for shipping unavailability.
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Code for shipping unavailability. Code for DCR/DCO unavailability.
     *
     * Valid values:
     * - 01 - Temporarily Unavailable
     * - 02 - Location Full
     * - 03 - Unavailable
     * - 04 - Weather
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for shipping unavailability. Code for DCR/DCO unavailability.
     *
     * Valid values:
     * - 01 - Temporarily Unavailable
     * - 02 - Location Full
     * - 03 - Unavailable
     * - 04 - Weather
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * Description for shipping unavailability.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description for shipping unavailability.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
}