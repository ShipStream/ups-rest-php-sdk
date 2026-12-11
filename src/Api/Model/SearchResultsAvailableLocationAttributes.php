<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SearchResultsAvailableLocationAttributes implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * OptionType is a container that indicates the type of the location attribute that are available. For example if the Option Type is RetailLocation the list of all available retail locations will be returned in 1 or many corresponding OptionCodes.
     *
     * @var AvailableLocationAttributesOptionType
     */
    public AvailableLocationAttributesOptionType $optionType;
    /**
     * Option code is a container that contains the information of a particular retail location type or additional service or program type that is available currently. One or more of this container will be returned to give all the available codes for Retail Type or Additional Services or Program Type.
     *
     * @var AvailableLocationAttributesOptionCode
     */
    public AvailableLocationAttributesOptionCode $optionCode;
    public function definedProperties(): array
    {
        return ['optionType' => 'OptionType', 'optionCode' => 'OptionCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * OptionType is a container that indicates the type of the location attribute that are available. For example if the Option Type is RetailLocation the list of all available retail locations will be returned in 1 or many corresponding OptionCodes.
     *
     * @return AvailableLocationAttributesOptionType
     */
    public function getOptionType(): AvailableLocationAttributesOptionType
    {
        return $this->optionType;
    }
    /**
     * OptionType is a container that indicates the type of the location attribute that are available. For example if the Option Type is RetailLocation the list of all available retail locations will be returned in 1 or many corresponding OptionCodes.
     *
     * @param AvailableLocationAttributesOptionType $optionType
     *
     * @return self
     */
    public function setOptionType(AvailableLocationAttributesOptionType $optionType): self
    {
        $this->optionType = $optionType;
        return $this;
    }
    /**
     * Option code is a container that contains the information of a particular retail location type or additional service or program type that is available currently. One or more of this container will be returned to give all the available codes for Retail Type or Additional Services or Program Type.
     *
     * @return AvailableLocationAttributesOptionCode
     */
    public function getOptionCode(): AvailableLocationAttributesOptionCode
    {
        return $this->optionCode;
    }
    /**
     * Option code is a container that contains the information of a particular retail location type or additional service or program type that is available currently. One or more of this container will be returned to give all the available codes for Retail Type or Additional Services or Program Type.
     *
     * @param AvailableLocationAttributesOptionCode $optionCode
     *
     * @return self
     */
    public function setOptionCode(AvailableLocationAttributesOptionCode $optionCode): self
    {
        $this->optionCode = $optionCode;
        return $this;
    }
}