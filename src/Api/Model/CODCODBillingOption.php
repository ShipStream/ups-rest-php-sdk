<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CODCODBillingOption implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The code associated with the COD billing option for the shipment service options.
     * Valid values:
     * 01 - Prepaid
     * 02 - Freight Collect
     *
     * @var string
     */
    public string $code;
    /**
     * A text description of the code for the COD billing option associated with the shipment service options.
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
     * The code associated with the COD billing option for the shipment service options.
     * Valid values:
     * 01 - Prepaid
     * 02 - Freight Collect
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code associated with the COD billing option for the shipment service options.
     * Valid values:
     * 01 - Prepaid
     * 02 - Freight Collect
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
     * A text description of the code for the COD billing option associated with the shipment service options.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * A text description of the code for the COD billing option associated with the shipment service options.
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