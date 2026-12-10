<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequestFreightOptions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Supports various optional indicators
     *
     * @var FreightOptionsShipmentServiceOptions
     */
    public FreightOptionsShipmentServiceOptions $shipmentServiceOptions;
    /**
     * Origin SLIC. This will be obtained from submitting a pickup service center request. See PickupGetFacilitiesServiceCenterRequest.
     *
     * @var string
     */
    public string $originServiceCenterCode;
    /**
     * Country or territory of Service Center SLIC chosen to drop off.
     *
     * @var string
     */
    public string $originServiceCountryCode;
    /**
     * Destination Address Container.
     *
     * @var FreightOptionsDestinationAddress
     */
    public FreightOptionsDestinationAddress $destinationAddress;
    /**
     * Refers to the ShipmentDetail Container under Freight Options
     *
     * @var FreightOptionsShipmentDetail
     */
    public FreightOptionsShipmentDetail $shipmentDetail;
    public function definedProperties(): array
    {
        return ['shipmentServiceOptions' => 'ShipmentServiceOptions', 'originServiceCenterCode' => 'OriginServiceCenterCode', 'originServiceCountryCode' => 'OriginServiceCountryCode', 'destinationAddress' => 'DestinationAddress', 'shipmentDetail' => 'ShipmentDetail'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Supports various optional indicators
     *
     * @return FreightOptionsShipmentServiceOptions
     */
    public function getShipmentServiceOptions(): FreightOptionsShipmentServiceOptions
    {
        return $this->shipmentServiceOptions;
    }
    /**
     * Supports various optional indicators
     *
     * @param FreightOptionsShipmentServiceOptions $shipmentServiceOptions
     *
     * @return self
     */
    public function setShipmentServiceOptions(FreightOptionsShipmentServiceOptions $shipmentServiceOptions): self
    {
        $this->shipmentServiceOptions = $shipmentServiceOptions;
        return $this;
    }
    /**
     * Origin SLIC. This will be obtained from submitting a pickup service center request. See PickupGetFacilitiesServiceCenterRequest.
     *
     * @return string
     */
    public function getOriginServiceCenterCode(): string
    {
        return $this->originServiceCenterCode;
    }
    /**
     * Origin SLIC. This will be obtained from submitting a pickup service center request. See PickupGetFacilitiesServiceCenterRequest.
     *
     * @param string $originServiceCenterCode
     *
     * @return self
     */
    public function setOriginServiceCenterCode(string $originServiceCenterCode): self
    {
        $this->originServiceCenterCode = $originServiceCenterCode;
        return $this;
    }
    /**
     * Country or territory of Service Center SLIC chosen to drop off.
     *
     * @return string
     */
    public function getOriginServiceCountryCode(): string
    {
        return $this->originServiceCountryCode;
    }
    /**
     * Country or territory of Service Center SLIC chosen to drop off.
     *
     * @param string $originServiceCountryCode
     *
     * @return self
     */
    public function setOriginServiceCountryCode(string $originServiceCountryCode): self
    {
        $this->originServiceCountryCode = $originServiceCountryCode;
        return $this;
    }
    /**
     * Destination Address Container.
     *
     * @return FreightOptionsDestinationAddress
     */
    public function getDestinationAddress(): FreightOptionsDestinationAddress
    {
        return $this->destinationAddress;
    }
    /**
     * Destination Address Container.
     *
     * @param FreightOptionsDestinationAddress $destinationAddress
     *
     * @return self
     */
    public function setDestinationAddress(FreightOptionsDestinationAddress $destinationAddress): self
    {
        $this->destinationAddress = $destinationAddress;
        return $this;
    }
    /**
     * Refers to the ShipmentDetail Container under Freight Options
     *
     * @return FreightOptionsShipmentDetail
     */
    public function getShipmentDetail(): FreightOptionsShipmentDetail
    {
        return $this->shipmentDetail;
    }
    /**
     * Refers to the ShipmentDetail Container under Freight Options
     *
     * @param FreightOptionsShipmentDetail $shipmentDetail
     *
     * @return self
     */
    public function setShipmentDetail(FreightOptionsShipmentDetail $shipmentDetail): self
    {
        $this->shipmentDetail = $shipmentDetail;
        return $this;
    }
}