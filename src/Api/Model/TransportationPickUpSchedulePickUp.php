<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class TransportationPickUpSchedulePickUp implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Day of week.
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
     * PickUpDetails container contains either pickup time or NoPickupIndicator. Either PickUpTime or NoPickupIndicator
     *
     * @var PickUpPickUpDetails
     */
    public PickUpPickUpDetails $pickUpDetails;
    public function definedProperties(): array
    {
        return ['dayOfWeek' => 'DayOfWeek', 'pickUpDetails' => 'PickUpDetails'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Day of week.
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
     * Day of week.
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
     * PickUpDetails container contains either pickup time or NoPickupIndicator. Either PickUpTime or NoPickupIndicator
     *
     * @return PickUpPickUpDetails
     */
    public function getPickUpDetails(): PickUpPickUpDetails
    {
        return $this->pickUpDetails;
    }
    /**
     * PickUpDetails container contains either pickup time or NoPickupIndicator. Either PickUpTime or NoPickupIndicator
     *
     * @param PickUpPickUpDetails $pickUpDetails
     *
     * @return self
     */
    public function setPickUpDetails(PickUpPickUpDetails $pickUpDetails): self
    {
        $this->pickUpDetails = $pickUpDetails;
        return $this;
    }
}