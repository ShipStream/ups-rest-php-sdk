<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LocatorRequestLocationSearchCriteria implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<LocationSearchCriteriaSearchOption>
     */
    public array $searchOption;
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in response; ranges from 1 to 50 with a default value of 5.
     *
     * @var string
     */
    public string $maximumListSize;
    /**
     * Defines the maximum radius the user wishes to search for a UPS location. If the user does not specify, the default value is 100 miles. Whole numbers only.
     * 
     * Valid values are:
     * 5-100 for UnitOfMeasure MI
     * 5-150 for UnitOfMesaure KM
     *
     * @var string
     */
    public string $searchRadius;
    /**
     * Allows for users to further define the search criteria. Refer to the rules specified in Service Search section.
     *
     * @var LocationSearchCriteriaServiceSearch
     */
    public LocationSearchCriteriaServiceSearch $serviceSearch;
    /**
     * Freight Will Call Search Container. Required if SearchOption is '05-Freight Will Call Search'
     *
     * @var LocationSearchCriteriaFreightWillCallSearch
     */
    public LocationSearchCriteriaFreightWillCallSearch $freightWillCallSearch;
    /**
     * Applicable for request option 64 only. This contains inclusion and exclusion criteria for address search. It also contains Account Number and Access Point Public ID search elements.
     *
     * @var LocationSearchCriteriaAccessPointSearch
     */
    public LocationSearchCriteriaAccessPointSearch $accessPointSearch;
    /**
     * Container to hold open times of the Location.
     *
     * @var LocationSearchCriteriaOpenTimeCriteria
     */
    public LocationSearchCriteriaOpenTimeCriteria $openTimeCriteria;
    /**
     * Brexit Filter. Applicable for country code GB; Pass the PostalCode for the address in the location search if Brexit functionality is desired. UAPs with postal code starts with BT returned when brexit filter starts with BT, else UAPs returned with non BT postal code. Applicable for UAP and Proximal building search.
     *
     * @var string
     */
    public string $brexitFilter;
    public function definedProperties(): array
    {
        return ['searchOption' => 'SearchOption', 'maximumListSize' => 'MaximumListSize', 'searchRadius' => 'SearchRadius', 'serviceSearch' => 'ServiceSearch', 'freightWillCallSearch' => 'FreightWillCallSearch', 'accessPointSearch' => 'AccessPointSearch', 'openTimeCriteria' => 'OpenTimeCriteria', 'brexitFilter' => 'BrexitFilter'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<LocationSearchCriteriaSearchOption>
     */
    public function getSearchOption(): array
    {
        return $this->searchOption;
    }
    /**
     * @param list<LocationSearchCriteriaSearchOption> $searchOption
     *
     * @return self
     */
    public function setSearchOption(array $searchOption): self
    {
        $this->searchOption = $searchOption;
        return $this;
    }
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in response; ranges from 1 to 50 with a default value of 5.
     *
     * @return string
     */
    public function getMaximumListSize(): string
    {
        return $this->maximumListSize;
    }
    /**
     * If present, indicates the maximum number of locations the client wishes to receive in response; ranges from 1 to 50 with a default value of 5.
     *
     * @param string $maximumListSize
     *
     * @return self
     */
    public function setMaximumListSize(string $maximumListSize): self
    {
        $this->maximumListSize = $maximumListSize;
        return $this;
    }
    /**
     * Defines the maximum radius the user wishes to search for a UPS location. If the user does not specify, the default value is 100 miles. Whole numbers only.
     *
     * Valid values are:
     * 5-100 for UnitOfMeasure MI
     * 5-150 for UnitOfMesaure KM
     *
     * @return string
     */
    public function getSearchRadius(): string
    {
        return $this->searchRadius;
    }
    /**
     * Defines the maximum radius the user wishes to search for a UPS location. If the user does not specify, the default value is 100 miles. Whole numbers only.
     *
     * Valid values are:
     * 5-100 for UnitOfMeasure MI
     * 5-150 for UnitOfMesaure KM
     *
     * @param string $searchRadius
     *
     * @return self
     */
    public function setSearchRadius(string $searchRadius): self
    {
        $this->searchRadius = $searchRadius;
        return $this;
    }
    /**
     * Allows for users to further define the search criteria. Refer to the rules specified in Service Search section.
     *
     * @return LocationSearchCriteriaServiceSearch
     */
    public function getServiceSearch(): LocationSearchCriteriaServiceSearch
    {
        return $this->serviceSearch;
    }
    /**
     * Allows for users to further define the search criteria. Refer to the rules specified in Service Search section.
     *
     * @param LocationSearchCriteriaServiceSearch $serviceSearch
     *
     * @return self
     */
    public function setServiceSearch(LocationSearchCriteriaServiceSearch $serviceSearch): self
    {
        $this->serviceSearch = $serviceSearch;
        return $this;
    }
    /**
     * Freight Will Call Search Container. Required if SearchOption is '05-Freight Will Call Search'
     *
     * @return LocationSearchCriteriaFreightWillCallSearch
     */
    public function getFreightWillCallSearch(): LocationSearchCriteriaFreightWillCallSearch
    {
        return $this->freightWillCallSearch;
    }
    /**
     * Freight Will Call Search Container. Required if SearchOption is '05-Freight Will Call Search'
     *
     * @param LocationSearchCriteriaFreightWillCallSearch $freightWillCallSearch
     *
     * @return self
     */
    public function setFreightWillCallSearch(LocationSearchCriteriaFreightWillCallSearch $freightWillCallSearch): self
    {
        $this->freightWillCallSearch = $freightWillCallSearch;
        return $this;
    }
    /**
     * Applicable for request option 64 only. This contains inclusion and exclusion criteria for address search. It also contains Account Number and Access Point Public ID search elements.
     *
     * @return LocationSearchCriteriaAccessPointSearch
     */
    public function getAccessPointSearch(): LocationSearchCriteriaAccessPointSearch
    {
        return $this->accessPointSearch;
    }
    /**
     * Applicable for request option 64 only. This contains inclusion and exclusion criteria for address search. It also contains Account Number and Access Point Public ID search elements.
     *
     * @param LocationSearchCriteriaAccessPointSearch $accessPointSearch
     *
     * @return self
     */
    public function setAccessPointSearch(LocationSearchCriteriaAccessPointSearch $accessPointSearch): self
    {
        $this->accessPointSearch = $accessPointSearch;
        return $this;
    }
    /**
     * Container to hold open times of the Location.
     *
     * @return LocationSearchCriteriaOpenTimeCriteria
     */
    public function getOpenTimeCriteria(): LocationSearchCriteriaOpenTimeCriteria
    {
        return $this->openTimeCriteria;
    }
    /**
     * Container to hold open times of the Location.
     *
     * @param LocationSearchCriteriaOpenTimeCriteria $openTimeCriteria
     *
     * @return self
     */
    public function setOpenTimeCriteria(LocationSearchCriteriaOpenTimeCriteria $openTimeCriteria): self
    {
        $this->openTimeCriteria = $openTimeCriteria;
        return $this;
    }
    /**
     * Brexit Filter. Applicable for country code GB; Pass the PostalCode for the address in the location search if Brexit functionality is desired. UAPs with postal code starts with BT returned when brexit filter starts with BT, else UAPs returned with non BT postal code. Applicable for UAP and Proximal building search.
     *
     * @return string
     */
    public function getBrexitFilter(): string
    {
        return $this->brexitFilter;
    }
    /**
     * Brexit Filter. Applicable for country code GB; Pass the PostalCode for the address in the location search if Brexit functionality is desired. UAPs with postal code starts with BT returned when brexit filter starts with BT, else UAPs returned with non BT postal code. Applicable for UAP and Proximal building search.
     *
     * @param string $brexitFilter
     *
     * @return self
     */
    public function setBrexitFilter(string $brexitFilter): self
    {
        $this->brexitFilter = $brexitFilter;
        return $this;
    }
}