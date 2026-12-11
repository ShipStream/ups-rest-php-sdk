<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityNMFCCommodity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * National Motor Freight Classification Commodity prime code.
     * Must be 6 digits representing the NMFC prime code.
     * This field is required if NMFCCommodity/SubCode is supplied.
     *
     * @var string
     */
    public string $primeCode;
    /**
     * National Motor Freight Classification Commodity sub code.
     * Must be 2 digits representing the NMFC sub code.
     * If this field is supplied, NMFCCommodity/PrimeCode also has to be supplied.
     *
     * @var string
     */
    public string $subCode;
    public function definedProperties(): array
    {
        return ['primeCode' => 'PrimeCode', 'subCode' => 'SubCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * National Motor Freight Classification Commodity prime code.
     * Must be 6 digits representing the NMFC prime code.
     * This field is required if NMFCCommodity/SubCode is supplied.
     *
     * @return string
     */
    public function getPrimeCode(): string
    {
        return $this->primeCode;
    }
    /**
     * National Motor Freight Classification Commodity prime code.
     * Must be 6 digits representing the NMFC prime code.
     * This field is required if NMFCCommodity/SubCode is supplied.
     *
     * @param string $primeCode
     *
     * @return self
     */
    public function setPrimeCode(string $primeCode): self
    {
        $this->primeCode = $primeCode;
        return $this;
    }
    /**
     * National Motor Freight Classification Commodity sub code.
     * Must be 2 digits representing the NMFC sub code.
     * If this field is supplied, NMFCCommodity/PrimeCode also has to be supplied.
     *
     * @return string
     */
    public function getSubCode(): string
    {
        return $this->subCode;
    }
    /**
     * National Motor Freight Classification Commodity sub code.
     * Must be 2 digits representing the NMFC sub code.
     * If this field is supplied, NMFCCommodity/PrimeCode also has to be supplied.
     *
     * @param string $subCode
     *
     * @return self
     */
    public function setSubCode(string $subCode): self
    {
        $this->subCode = $subCode;
        return $this;
    }
}