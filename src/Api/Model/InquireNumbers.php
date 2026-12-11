<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class InquireNumbers implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>
     */
    public array $inquiryNumbers;
    public function definedProperties(): array
    {
        return ['inquiryNumbers' => 'inquiryNumbers'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<string>
     */
    public function getInquiryNumbers(): array
    {
        return $this->inquiryNumbers;
    }
    /**
     * @param list<string> $inquiryNumbers
     *
     * @return self
     */
    public function setInquiryNumbers(array $inquiryNumbers): self
    {
        $this->inquiryNumbers = $inquiryNumbers;
        return $this;
    }
}