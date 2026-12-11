<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class IncludeCriteriaServiceOfferingList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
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
     * @return list<ServiceOfferingListServiceOffering>
     */
    public function getServiceOffering(): array
    {
        return $this->serviceOffering;
    }
    /**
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