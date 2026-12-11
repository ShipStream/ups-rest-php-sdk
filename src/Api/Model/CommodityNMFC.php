<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CommodityNMFC implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Specifies the Commodity's NMFC prime code.  Required if NMFC Container is present.
     *
     * @var string
     */
    public string $primeCode;
    /**
     * Specifies the Commodity's NMFC sub code.  Needs to be provided when the SubCode associated with the PrimeCode is other than 00. UPS defaults the sub value to 00 if not provided. If provided the Sub Code should be associated with the PrimeCode of the NMFC.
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
     * Specifies the Commodity's NMFC prime code.  Required if NMFC Container is present.
     *
     * @return string
     */
    public function getPrimeCode(): string
    {
        return $this->primeCode;
    }
    /**
     * Specifies the Commodity's NMFC prime code.  Required if NMFC Container is present.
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
     * Specifies the Commodity's NMFC sub code.  Needs to be provided when the SubCode associated with the PrimeCode is other than 00. UPS defaults the sub value to 00 if not provided. If provided the Sub Code should be associated with the PrimeCode of the NMFC.
     *
     * @return string
     */
    public function getSubCode(): string
    {
        return $this->subCode;
    }
    /**
     * Specifies the Commodity's NMFC sub code.  Needs to be provided when the SubCode associated with the PrimeCode is other than 00. UPS defaults the sub value to 00 if not provided. If provided the Sub Code should be associated with the PrimeCode of the NMFC.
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