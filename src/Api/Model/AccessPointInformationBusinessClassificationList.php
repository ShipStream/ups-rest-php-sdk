<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointInformationBusinessClassificationList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold Business classification of UPS access point.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<BusinessClassificationListBusinessClassification>
     */
    public array $businessClassification;
    public function definedProperties(): array
    {
        return ['businessClassification' => 'BusinessClassification'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold Business classification of UPS access point.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<BusinessClassificationListBusinessClassification>
     */
    public function getBusinessClassification(): array
    {
        return $this->businessClassification;
    }
    /**
     * Container to hold Business classification of UPS access point.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<BusinessClassificationListBusinessClassification> $businessClassification
     *
     * @return self
     */
    public function setBusinessClassification(array $businessClassification): self
    {
        $this->businessClassification = $businessClassification;
        return $this;
    }
}