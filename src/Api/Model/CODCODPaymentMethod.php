<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CODCODPaymentMethod implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The code associated with the COD payment method for the shipment service options.
     * Valid values:
     * M - Company Check
     * R - Certified Check
     *
     * @var string
     */
    public string $code;
    /**
     * A text description of the code for the COD payment method associated with the shipment service options.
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
     * The code associated with the COD payment method for the shipment service options.
     * Valid values:
     * M - Company Check
     * R - Certified Check
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code associated with the COD payment method for the shipment service options.
     * Valid values:
     * M - Company Check
     * R - Certified Check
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
     * A text description of the code for the COD payment method associated with the shipment service options.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * A text description of the code for the COD payment method associated with the shipment service options.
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