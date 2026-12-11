<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FRSPaymentInformationType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid codes:
     * - 01 = Prepaid
     * - 02 = FreightCollect
     * - 03 = ThirdParty
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Specifies the description for Ground Freight Pricing payment type.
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
     * Valid codes:
     * - 01 = Prepaid
     * - 02 = FreightCollect
     * - 03 = ThirdParty
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Valid codes:
     * - 01 = Prepaid
     * - 02 = FreightCollect
     * - 03 = ThirdParty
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
     * Specifies the description for Ground Freight Pricing payment type.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Specifies the description for Ground Freight Pricing payment type.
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