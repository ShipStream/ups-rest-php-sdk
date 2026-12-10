<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AvailableLocationAttributesTransportationPickUpSchedulePickUp implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Day of the week for scheduled pickup. Valid values are:
     * - 1 - Sunday
     * - 2 - Monday
     * - 3 - Tuesday
     * - 4 - Wednesday
     * - 5 - Thursday
     * - 6 - Friday
     * - 7 - Saturday.
     * 
     *
     * @var string
     */
    public string $dayOfWeek;
    /**
     * Container to hold information regarding pickup time and pickup availability indicator.
     *
     * @var AvailableLocationAttributesPickUpPickUpDetails
     */
    public AvailableLocationAttributesPickUpPickUpDetails $pickUpDetails;
    public function definedProperties(): array
    {
        return ['dayOfWeek' => 'DayOfWeek', 'pickUpDetails' => 'PickUpDetails'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Day of the week for scheduled pickup. Valid values are:
     * - 1 - Sunday
     * - 2 - Monday
     * - 3 - Tuesday
     * - 4 - Wednesday
     * - 5 - Thursday
     * - 6 - Friday
     * - 7 - Saturday.
     *
     * @return string
     */
    public function getDayOfWeek(): string
    {
        return $this->dayOfWeek;
    }
    /**
     * Day of the week for scheduled pickup. Valid values are:
     * - 1 - Sunday
     * - 2 - Monday
     * - 3 - Tuesday
     * - 4 - Wednesday
     * - 5 - Thursday
     * - 6 - Friday
     * - 7 - Saturday.
     *
     * @param string $dayOfWeek
     *
     * @return self
     */
    public function setDayOfWeek(string $dayOfWeek): self
    {
        $this->dayOfWeek = $dayOfWeek;
        return $this;
    }
    /**
     * Container to hold information regarding pickup time and pickup availability indicator.
     *
     * @return AvailableLocationAttributesPickUpPickUpDetails
     */
    public function getPickUpDetails(): AvailableLocationAttributesPickUpPickUpDetails
    {
        return $this->pickUpDetails;
    }
    /**
     * Container to hold information regarding pickup time and pickup availability indicator.
     *
     * @param AvailableLocationAttributesPickUpPickUpDetails $pickUpDetails
     *
     * @return self
     */
    public function setPickUpDetails(AvailableLocationAttributesPickUpPickUpDetails $pickUpDetails): self
    {
        $this->pickUpDetails = $pickUpDetails;
        return $this;
    }
}