<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ValidationList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<string>
     */
    public array $invalidFieldList;
    /**
     * @var list<string>
     */
    public array $invalidFieldListCodes;
    /**
     * Returned as true when destination address has a candidate list
     *
     * @var bool
     */
    public bool $destinationAmbiguous;
    /**
     * Returned as true when original address has a candidate list.
     *
     * @var bool
     */
    public bool $originAmbiguous;
    public function definedProperties(): array
    {
        return ['invalidFieldList' => 'invalidFieldList', 'invalidFieldListCodes' => 'invalidFieldListCodes', 'destinationAmbiguous' => 'destinationAmbiguous', 'originAmbiguous' => 'originAmbiguous'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<string>
     */
    public function getInvalidFieldList(): array
    {
        return $this->invalidFieldList;
    }
    /**
     * @param list<string> $invalidFieldList
     *
     * @return self
     */
    public function setInvalidFieldList(array $invalidFieldList): self
    {
        $this->invalidFieldList = $invalidFieldList;
        return $this;
    }
    /**
     * @return list<string>
     */
    public function getInvalidFieldListCodes(): array
    {
        return $this->invalidFieldListCodes;
    }
    /**
     * @param list<string> $invalidFieldListCodes
     *
     * @return self
     */
    public function setInvalidFieldListCodes(array $invalidFieldListCodes): self
    {
        $this->invalidFieldListCodes = $invalidFieldListCodes;
        return $this;
    }
    /**
     * Returned as true when destination address has a candidate list
     *
     * @return bool
     */
    public function getDestinationAmbiguous(): bool
    {
        return $this->destinationAmbiguous;
    }
    /**
     * Returned as true when destination address has a candidate list
     *
     * @param bool $destinationAmbiguous
     *
     * @return self
     */
    public function setDestinationAmbiguous(bool $destinationAmbiguous): self
    {
        $this->destinationAmbiguous = $destinationAmbiguous;
        return $this;
    }
    /**
     * Returned as true when original address has a candidate list.
     *
     * @return bool
     */
    public function getOriginAmbiguous(): bool
    {
        return $this->originAmbiguous;
    }
    /**
     * Returned as true when original address has a candidate list.
     *
     * @param bool $originAmbiguous
     *
     * @return self
     */
    public function setOriginAmbiguous(bool $originAmbiguous): self
    {
        $this->originAmbiguous = $originAmbiguous;
        return $this;
    }
}