<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointSearchIncludeCriteria implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This contains the list of Merchant Account numbers to be used for finding private network access points.
     *
     * @var IncludeCriteriaMerchantAccountNumberList
     */
    public IncludeCriteriaMerchantAccountNumberList $merchantAccountNumberList;
    /**
     * Container to hold one or more search criteria for UPS Access Points that allow DCR, Shipping and ClickAndCollect access. Only applicable when the UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @var IncludeCriteriaSearchFilter
     */
    public IncludeCriteriaSearchFilter $searchFilter;
    /**
     * Container to hold end point service offering List for UPS Access point. Applicable only when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @var IncludeCriteriaServiceOfferingList
     */
    public IncludeCriteriaServiceOfferingList $serviceOfferingList;
    public function definedProperties(): array
    {
        return ['merchantAccountNumberList' => 'MerchantAccountNumberList', 'searchFilter' => 'SearchFilter', 'serviceOfferingList' => 'ServiceOfferingList'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This contains the list of Merchant Account numbers to be used for finding private network access points.
     *
     * @return IncludeCriteriaMerchantAccountNumberList
     */
    public function getMerchantAccountNumberList(): IncludeCriteriaMerchantAccountNumberList
    {
        return $this->merchantAccountNumberList;
    }
    /**
     * This contains the list of Merchant Account numbers to be used for finding private network access points.
     *
     * @param IncludeCriteriaMerchantAccountNumberList $merchantAccountNumberList
     *
     * @return self
     */
    public function setMerchantAccountNumberList(IncludeCriteriaMerchantAccountNumberList $merchantAccountNumberList): self
    {
        $this->merchantAccountNumberList = $merchantAccountNumberList;
        return $this;
    }
    /**
     * Container to hold one or more search criteria for UPS Access Points that allow DCR, Shipping and ClickAndCollect access. Only applicable when the UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @return IncludeCriteriaSearchFilter
     */
    public function getSearchFilter(): IncludeCriteriaSearchFilter
    {
        return $this->searchFilter;
    }
    /**
     * Container to hold one or more search criteria for UPS Access Points that allow DCR, Shipping and ClickAndCollect access. Only applicable when the UPS access point candidate list is obtained in search by address or geocode search.
     *
     * @param IncludeCriteriaSearchFilter $searchFilter
     *
     * @return self
     */
    public function setSearchFilter(IncludeCriteriaSearchFilter $searchFilter): self
    {
        $this->searchFilter = $searchFilter;
        return $this;
    }
    /**
     * Container to hold end point service offering List for UPS Access point. Applicable only when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @return IncludeCriteriaServiceOfferingList
     */
    public function getServiceOfferingList(): IncludeCriteriaServiceOfferingList
    {
        return $this->serviceOfferingList;
    }
    /**
     * Container to hold end point service offering List for UPS Access point. Applicable only when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @param IncludeCriteriaServiceOfferingList $serviceOfferingList
     *
     * @return self
     */
    public function setServiceOfferingList(IncludeCriteriaServiceOfferingList $serviceOfferingList): self
    {
        $this->serviceOfferingList = $serviceOfferingList;
        return $this;
    }
}