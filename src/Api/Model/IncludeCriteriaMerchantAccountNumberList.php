<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class IncludeCriteriaMerchantAccountNumberList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Account number to be used for a private network access point search where a UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @var list<string>
     */
    public array $merchantAccountNumber;
    public function definedProperties(): array
    {
        return ['merchantAccountNumber' => 'MerchantAccountNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Account number to be used for a private network access point search where a UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @return list<string>
     */
    public function getMerchantAccountNumber(): array
    {
        return $this->merchantAccountNumber;
    }
    /**
     * Account number to be used for a private network access point search where a UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @param list<string> $merchantAccountNumber
     *
     * @return self
     */
    public function setMerchantAccountNumber(array $merchantAccountNumber): self
    {
        $this->merchantAccountNumber = $merchantAccountNumber;
        return $this;
    }
}