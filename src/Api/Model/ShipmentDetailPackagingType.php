<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentDetailPackagingType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The code for the UPS packaging type associated with the shipment.
     * For valid values, see Package Type Codes in the Appendix.
     *
     * @var string
     */
    public string $code;
    /**
     * A text description of the code for the UPS packaging type associated with the shipment.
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
     * The code for the UPS packaging type associated with the shipment.
     * For valid values, see Package Type Codes in the Appendix.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code for the UPS packaging type associated with the shipment.
     * For valid values, see Package Type Codes in the Appendix.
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
     * A text description of the code for the UPS packaging type associated with the shipment.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * A text description of the code for the UPS packaging type associated with the shipment.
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