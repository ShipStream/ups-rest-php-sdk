<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationLocationAttribute implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var LocationAttributeOptionType
     */
    public LocationAttributeOptionType $optionType;
    /**
     * Option code is a container that contains the information of a particular type of Location or retail location or additional service or program type that the drop location contains.
     * 
     * If the OptionType is Location or Retail Location Type there will be one code since each location has only one location type or retail location type.
     * 
     * If the Option type is additional services or program types there can be one or more option codes.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<LocationAttributeOptionCode>
     */
    public array $optionCode;
    public function definedProperties(): array
    {
        return ['optionType' => 'OptionType', 'optionCode' => 'OptionCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return LocationAttributeOptionType
     */
    public function getOptionType(): LocationAttributeOptionType
    {
        return $this->optionType;
    }
    /**
     * @param LocationAttributeOptionType $optionType
     *
     * @return self
     */
    public function setOptionType(LocationAttributeOptionType $optionType): self
    {
        $this->optionType = $optionType;
        return $this;
    }
    /**
     * Option code is a container that contains the information of a particular type of Location or retail location or additional service or program type that the drop location contains.
     *
     * If the OptionType is Location or Retail Location Type there will be one code since each location has only one location type or retail location type.
     *
     * If the Option type is additional services or program types there can be one or more option codes.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<LocationAttributeOptionCode>
     */
    public function getOptionCode(): array
    {
        return $this->optionCode;
    }
    /**
     * Option code is a container that contains the information of a particular type of Location or retail location or additional service or program type that the drop location contains.
     *
     * If the OptionType is Location or Retail Location Type there will be one code since each location has only one location type or retail location type.
     *
     * If the Option type is additional services or program types there can be one or more option codes.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<LocationAttributeOptionCode> $optionCode
     *
     * @return self
     */
    public function setOptionCode(array $optionCode): self
    {
        $this->optionCode = $optionCode;
        return $this;
    }
}