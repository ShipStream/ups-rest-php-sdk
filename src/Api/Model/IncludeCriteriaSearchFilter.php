<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class IncludeCriteriaSearchFilter implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * DCR/DCO Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search for access points with DCR. Any data in the element is ignored.
     *
     * @var string
     */
    public string $dCRIndicator;
    /**
     * Shipping Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search of access points with shipping availability. Any data in it is ignored.
     *
     * @var string
     */
    public string $shippingAvailabilityIndicator;
    /**
     * Value for the number of days to check for shipping availability from the current day. When this value is present, ShippingAvailabilityIndicator is implied implicitly.
     *
     * @var string
     */
    public string $shipperPreparationDelay;
    /**
     * This contains the distance (in given UnitOfMeasurement) wherin to sort the click and collect access point locations above other access point locations when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @var string
     */
    public string $clickAndCollectSortWithDistance;
    public function definedProperties(): array
    {
        return ['dCRIndicator' => 'DCRIndicator', 'shippingAvailabilityIndicator' => 'ShippingAvailabilityIndicator', 'shipperPreparationDelay' => 'ShipperPreparationDelay', 'clickAndCollectSortWithDistance' => 'ClickAndCollectSortWithDistance'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * DCR/DCO Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search for access points with DCR. Any data in the element is ignored.
     *
     * @return string
     */
    public function getDCRIndicator(): string
    {
        return $this->dCRIndicator;
    }
    /**
     * DCR/DCO Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search for access points with DCR. Any data in the element is ignored.
     *
     * @param string $dCRIndicator
     *
     * @return self
     */
    public function setDCRIndicator(string $dCRIndicator): self
    {
        $this->dCRIndicator = $dCRIndicator;
        return $this;
    }
    /**
     * Shipping Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search of access points with shipping availability. Any data in it is ignored.
     *
     * @return string
     */
    public function getShippingAvailabilityIndicator(): string
    {
        return $this->shippingAvailabilityIndicator;
    }
    /**
     * Shipping Availability indicator for UPS Access Point. Either this indicator is present or not present. Presence indicates a search of access points with shipping availability. Any data in it is ignored.
     *
     * @param string $shippingAvailabilityIndicator
     *
     * @return self
     */
    public function setShippingAvailabilityIndicator(string $shippingAvailabilityIndicator): self
    {
        $this->shippingAvailabilityIndicator = $shippingAvailabilityIndicator;
        return $this;
    }
    /**
     * Value for the number of days to check for shipping availability from the current day. When this value is present, ShippingAvailabilityIndicator is implied implicitly.
     *
     * @return string
     */
    public function getShipperPreparationDelay(): string
    {
        return $this->shipperPreparationDelay;
    }
    /**
     * Value for the number of days to check for shipping availability from the current day. When this value is present, ShippingAvailabilityIndicator is implied implicitly.
     *
     * @param string $shipperPreparationDelay
     *
     * @return self
     */
    public function setShipperPreparationDelay(string $shipperPreparationDelay): self
    {
        $this->shipperPreparationDelay = $shipperPreparationDelay;
        return $this;
    }
    /**
     * This contains the distance (in given UnitOfMeasurement) wherin to sort the click and collect access point locations above other access point locations when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @return string
     */
    public function getClickAndCollectSortWithDistance(): string
    {
        return $this->clickAndCollectSortWithDistance;
    }
    /**
     * This contains the distance (in given UnitOfMeasurement) wherin to sort the click and collect access point locations above other access point locations when a UPS Access Point candidate list is obtained in search by address or geocode search.
     *
     * @param string $clickAndCollectSortWithDistance
     *
     * @return self
     */
    public function setClickAndCollectSortWithDistance(string $clickAndCollectSortWithDistance): self
    {
        $this->clickAndCollectSortWithDistance = $clickAndCollectSortWithDistance;
        return $this;
    }
}