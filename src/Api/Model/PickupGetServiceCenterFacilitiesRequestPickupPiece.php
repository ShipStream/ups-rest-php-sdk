<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupGetServiceCenterFacilitiesRequestPickupPiece implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The service code.
     * 96 = WWEF  Required for WWEF shipments.
     *
     * @var string
     */
    public string $serviceCode;
    /**
     * The container type
     * 03 = PALLET  Required for WWEF shipments.
     *
     * @var string
     */
    public string $containerCode;
    public function definedProperties(): array
    {
        return ['serviceCode' => 'ServiceCode', 'containerCode' => 'ContainerCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The service code.
     * 96 = WWEF  Required for WWEF shipments.
     *
     * @return string
     */
    public function getServiceCode(): string
    {
        return $this->serviceCode;
    }
    /**
     * The service code.
     * 96 = WWEF  Required for WWEF shipments.
     *
     * @param string $serviceCode
     *
     * @return self
     */
    public function setServiceCode(string $serviceCode): self
    {
        $this->serviceCode = $serviceCode;
        return $this;
    }
    /**
     * The container type
     * 03 = PALLET  Required for WWEF shipments.
     *
     * @return string
     */
    public function getContainerCode(): string
    {
        return $this->containerCode;
    }
    /**
     * The container type
     * 03 = PALLET  Required for WWEF shipments.
     *
     * @param string $containerCode
     *
     * @return self
     */
    public function setContainerCode(string $containerCode): self
    {
        $this->containerCode = $containerCode;
        return $this;
    }
}