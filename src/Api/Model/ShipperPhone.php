<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipperPhone implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipper's phone Number.  Valid values are 0 - 9.
     * 
     * If Shipper country or territory is US, PR, CA, and VI, the layout is:
     * area code, 7 digit PhoneNumber or
     * area code, 7 digit PhoneNumber, 4 digit extension number.
     * 
     * For other countries or territories, the layout is: country or territory code, area code, 7 digit number.
     * 
     * A phone number is required if destination is international.
     * 
     *
     * @var string
     */
    public string $number;
    /**
     * Shipper's phone extension.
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
     * Shipper's phone Number.  Valid values are 0 - 9.
     *
     * If Shipper country or territory is US, PR, CA, and VI, the layout is:
     * area code, 7 digit PhoneNumber or
     * area code, 7 digit PhoneNumber, 4 digit extension number.
     *
     * For other countries or territories, the layout is: country or territory code, area code, 7 digit number.
     *
     * A phone number is required if destination is international.
     *
     * @return string
     */
    public function getNumber(): string
    {
        return $this->number;
    }
    /**
     * Shipper's phone Number.  Valid values are 0 - 9.
     *
     * If Shipper country or territory is US, PR, CA, and VI, the layout is:
     * area code, 7 digit PhoneNumber or
     * area code, 7 digit PhoneNumber, 4 digit extension number.
     *
     * For other countries or territories, the layout is: country or territory code, area code, 7 digit number.
     *
     * A phone number is required if destination is international.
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
     * Shipper's phone extension.
     *
     * @return string
     */
    public function getExtension(): string
    {
        return $this->extension;
    }
    /**
     * Shipper's phone extension.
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