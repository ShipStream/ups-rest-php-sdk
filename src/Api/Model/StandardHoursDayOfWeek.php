<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class StandardHoursDayOfWeek implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Day of week.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday.
     *
     * @var string
     */
    public string $day;
    /**
     * Open time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @var list<string>|null
     */
    public ?array $openHours;
    /**
     * Close time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @var list<string>|null
     */
    public ?array $closeHours;
    /**
     * LatestDropOffHours for Hour Type 50. Latest Drop Off time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @var string
     */
    public string $latestDropOffHours;
    /**
     * PrepHours for Hour Type 51. Prep Hours of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @var string
     */
    public string $prepHours;
    /**
     * Presence absence Indicator. Indicator present means location is closed.
     *
     * @var string
     */
    public string $closedIndicator;
    /**
     * Presence/ Absence Indicator. Presence denotes  for the given day, if the location is open 24 hours. Absence denotes the location is not open for 24 hours on the given day.
     *
     * @var string
     */
    public string $open24HoursIndicator;
    public function definedProperties(): array
    {
        return ['day' => 'Day', 'openHours' => 'OpenHours', 'closeHours' => 'CloseHours', 'latestDropOffHours' => 'LatestDropOffHours', 'prepHours' => 'PrepHours', 'closedIndicator' => 'ClosedIndicator', 'open24HoursIndicator' => 'Open24HoursIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Day of week.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday.
     *
     * @return string
     */
    public function getDay(): string
    {
        return $this->day;
    }
    /**
     * Day of week.
     * Valid values:
     * 1-Sunday
     * 2-Monday
     * 3-Tuesday
     * 4-Wednesday
     * 5-Thursday
     * 6-Friday
     * 7-Saturday.
     *
     * @param string $day
     *
     * @return self
     */
    public function setDay(string $day): self
    {
        $this->day = $day;
        return $this;
    }
    /**
     * Open time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @return list<string>|null
     */
    public function getOpenHours(): ?array
    {
        return $this->openHours ?? null;
    }
    /**
     * Open time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @param list<string>|null $openHours
     *
     * @return self
     */
    public function setOpenHours(?array $openHours): self
    {
        $this->openHours = $openHours;
        return $this;
    }
    /**
     * Close time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @return list<string>|null
     */
    public function getCloseHours(): ?array
    {
        return $this->closeHours ?? null;
    }
    /**
     * Close time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @param list<string>|null $closeHours
     *
     * @return self
     */
    public function setCloseHours(?array $closeHours): self
    {
        $this->closeHours = $closeHours;
        return $this;
    }
    /**
     * LatestDropOffHours for Hour Type 50. Latest Drop Off time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @return string
     */
    public function getLatestDropOffHours(): string
    {
        return $this->latestDropOffHours;
    }
    /**
     * LatestDropOffHours for Hour Type 50. Latest Drop Off time of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @param string $latestDropOffHours
     *
     * @return self
     */
    public function setLatestDropOffHours(string $latestDropOffHours): self
    {
        $this->latestDropOffHours = $latestDropOffHours;
        return $this;
    }
    /**
     * PrepHours for Hour Type 51. Prep Hours of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @return string
     */
    public function getPrepHours(): string
    {
        return $this->prepHours;
    }
    /**
     * PrepHours for Hour Type 51. Prep Hours of a location in military format (HHMM) e.g. 930, 1700, 1845 etc. with exception for midnight. For midnight the time will be returned as 0.
     *
     * @param string $prepHours
     *
     * @return self
     */
    public function setPrepHours(string $prepHours): self
    {
        $this->prepHours = $prepHours;
        return $this;
    }
    /**
     * Presence absence Indicator. Indicator present means location is closed.
     *
     * @return string
     */
    public function getClosedIndicator(): string
    {
        return $this->closedIndicator;
    }
    /**
     * Presence absence Indicator. Indicator present means location is closed.
     *
     * @param string $closedIndicator
     *
     * @return self
     */
    public function setClosedIndicator(string $closedIndicator): self
    {
        $this->closedIndicator = $closedIndicator;
        return $this;
    }
    /**
     * Presence/ Absence Indicator. Presence denotes  for the given day, if the location is open 24 hours. Absence denotes the location is not open for 24 hours on the given day.
     *
     * @return string
     */
    public function getOpen24HoursIndicator(): string
    {
        return $this->open24HoursIndicator;
    }
    /**
     * Presence/ Absence Indicator. Presence denotes  for the given day, if the location is open 24 hours. Absence denotes the location is not open for 24 hours on the given day.
     *
     * @param string $open24HoursIndicator
     *
     * @return self
     */
    public function setOpen24HoursIndicator(string $open24HoursIndicator): self
    {
        $this->open24HoursIndicator = $open24HoursIndicator;
        return $this;
    }
}