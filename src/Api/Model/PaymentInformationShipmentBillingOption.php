<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PaymentInformationShipmentBillingOption implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Billing Option Code.
     * Valid values:
     * 10 - Prepaid
     * 30 - Bill to Third Party
     * 40 - Freight Collect
     *
     * @var string
     */
    public string $code;
    /**
     * Billing Option Description.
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
     * Billing Option Code.
     * Valid values:
     * 10 - Prepaid
     * 30 - Bill to Third Party
     * 40 - Freight Collect
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Billing Option Code.
     * Valid values:
     * 10 - Prepaid
     * 30 - Bill to Third Party
     * 40 - Freight Collect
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
     * Billing Option Description.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Billing Option Description.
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