<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentDeliveryTimeInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid values are:
     * - 02 - Document only
     * - 03 - Non-Document
     * - 04 - WWEF Pallet
     * - 07 - Domestic Pallet
     * 
     * If 04 is included, Worldwide Express Freight and UPS Worldwide Express Freight Midday services (if applicable) will be included in the response.
     * 
     *
     * @var string
     */
    public string $packageBillType;
    /**
     * Pickup container.
     *
     * @var DeliveryTimeInformationPickup
     */
    public DeliveryTimeInformationPickup $pickup;
    /**
     * @var list<DeliveryTimeInformationReturnContractServices>
     */
    public array $returnContractServices;
    public function definedProperties(): array
    {
        return ['packageBillType' => 'PackageBillType', 'pickup' => 'Pickup', 'returnContractServices' => 'ReturnContractServices'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid values are:
     * - 02 - Document only
     * - 03 - Non-Document
     * - 04 - WWEF Pallet
     * - 07 - Domestic Pallet
     *
     * If 04 is included, Worldwide Express Freight and UPS Worldwide Express Freight Midday services (if applicable) will be included in the response.
     *
     * @return string
     */
    public function getPackageBillType(): string
    {
        return $this->packageBillType;
    }
    /**
     * Valid values are:
     * - 02 - Document only
     * - 03 - Non-Document
     * - 04 - WWEF Pallet
     * - 07 - Domestic Pallet
     *
     * If 04 is included, Worldwide Express Freight and UPS Worldwide Express Freight Midday services (if applicable) will be included in the response.
     *
     * @param string $packageBillType
     *
     * @return self
     */
    public function setPackageBillType(string $packageBillType): self
    {
        $this->packageBillType = $packageBillType;
        return $this;
    }
    /**
     * Pickup container.
     *
     * @return DeliveryTimeInformationPickup
     */
    public function getPickup(): DeliveryTimeInformationPickup
    {
        return $this->pickup;
    }
    /**
     * Pickup container.
     *
     * @param DeliveryTimeInformationPickup $pickup
     *
     * @return self
     */
    public function setPickup(DeliveryTimeInformationPickup $pickup): self
    {
        $this->pickup = $pickup;
        return $this;
    }
    /**
     * @return list<DeliveryTimeInformationReturnContractServices>
     */
    public function getReturnContractServices(): array
    {
        return $this->returnContractServices;
    }
    /**
     * @param list<DeliveryTimeInformationReturnContractServices> $returnContractServices
     *
     * @return self
     */
    public function setReturnContractServices(array $returnContractServices): self
    {
        $this->returnContractServices = $returnContractServices;
        return $this;
    }
}