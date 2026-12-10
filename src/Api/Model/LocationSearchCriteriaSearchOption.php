<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocationSearchCriteriaSearchOption implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * OptionType is a container that indicates the type of search for locations. There are 5 types of search. They are search by: Location, Retail Location, Additional Services, Program Type, and a Service Level Option.
     * If search criteria by Location or Retail Location is not provided the default search of The UPS Store, UPS Center, UPS Drop Box, and Authorized Shipping Outlet location types will be performed.
     *
     * @var SearchOptionOptionType
     */
    public SearchOptionOptionType $optionType;
    /**
     * @var list<SearchOptionOptionCode>
     */
    public array $optionCode;
    /**
     * The relation container will contain the relation parameter (And/Or) that has to be used among multiple option codes in the location search.
     * 
     * This is only applicable to option type Additional Services and Program Types. If this container is not present for Additional Services and Program Types, the default relation of And is used.
     *
     * @var SearchOptionRelation
     */
    public SearchOptionRelation $relation;
    public function definedProperties(): array
    {
        return ['optionType' => 'OptionType', 'optionCode' => 'OptionCode', 'relation' => 'Relation'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * OptionType is a container that indicates the type of search for locations. There are 5 types of search. They are search by: Location, Retail Location, Additional Services, Program Type, and a Service Level Option.
     * If search criteria by Location or Retail Location is not provided the default search of The UPS Store, UPS Center, UPS Drop Box, and Authorized Shipping Outlet location types will be performed.
     *
     * @return SearchOptionOptionType
     */
    public function getOptionType(): SearchOptionOptionType
    {
        return $this->optionType;
    }
    /**
     * OptionType is a container that indicates the type of search for locations. There are 5 types of search. They are search by: Location, Retail Location, Additional Services, Program Type, and a Service Level Option.
     * If search criteria by Location or Retail Location is not provided the default search of The UPS Store, UPS Center, UPS Drop Box, and Authorized Shipping Outlet location types will be performed.
     *
     * @param SearchOptionOptionType $optionType
     *
     * @return self
     */
    public function setOptionType(SearchOptionOptionType $optionType): self
    {
        $this->optionType = $optionType;
        return $this;
    }
    /**
     * @return list<SearchOptionOptionCode>
     */
    public function getOptionCode(): array
    {
        return $this->optionCode;
    }
    /**
     * @param list<SearchOptionOptionCode> $optionCode
     *
     * @return self
     */
    public function setOptionCode(array $optionCode): self
    {
        $this->optionCode = $optionCode;
        return $this;
    }
    /**
     * The relation container will contain the relation parameter (And/Or) that has to be used among multiple option codes in the location search.
     *
     * This is only applicable to option type Additional Services and Program Types. If this container is not present for Additional Services and Program Types, the default relation of And is used.
     *
     * @return SearchOptionRelation
     */
    public function getRelation(): SearchOptionRelation
    {
        return $this->relation;
    }
    /**
     * The relation container will contain the relation parameter (And/Or) that has to be used among multiple option codes in the location search.
     *
     * This is only applicable to option type Additional Services and Program Types. If this container is not present for Additional Services and Program Types, the default relation of And is used.
     *
     * @param SearchOptionRelation $relation
     *
     * @return self
     */
    public function setRelation(SearchOptionRelation $relation): self
    {
        $this->relation = $relation;
        return $this;
    }
}