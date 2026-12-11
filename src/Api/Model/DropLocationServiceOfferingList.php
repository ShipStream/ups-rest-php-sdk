<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationServiceOfferingList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for Service offering code.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<ServiceOfferingListServiceOffering>
     */
    public array $serviceOffering;
    public function definedProperties(): array
    {
        return ['serviceOffering' => 'ServiceOffering'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for Service offering code.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<ServiceOfferingListServiceOffering>
     */
    public function getServiceOffering(): array
    {
        return $this->serviceOffering;
    }
    /**
     * Container for Service offering code.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<ServiceOfferingListServiceOffering> $serviceOffering
     *
     * @return self
     */
    public function setServiceOffering(array $serviceOffering): self
    {
        $this->serviceOffering = $serviceOffering;
        return $this;
    }
}