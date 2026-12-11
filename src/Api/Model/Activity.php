<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Activity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The date of the activity. Format: YYYYMMDD
     *
     * @var string
     */
    public string $date;
    /**
     * gmtDate
     *
     * @var string
     */
    public string $gmtDate;
    /**
     * gmtOffset
     *
     * @var string
     */
    public string $gmtOffset;
    /**
     * gmtTime
     *
     * @var string
     */
    public string $gmtTime;
    /**
     * @var Location
     */
    public Location $location;
    /**
     * The container which has the current package status
     *
     * @var Status
     */
    public Status $status;
    /**
     * The time of the activity. Format: HHMMSS (24 hr)
     *
     * @var string
     */
    public string $time;
    public function definedProperties(): array
    {
        return ['date' => 'date', 'gmtDate' => 'gmtDate', 'gmtOffset' => 'gmtOffset', 'gmtTime' => 'gmtTime', 'location' => 'location', 'status' => 'status', 'time' => 'time'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The date of the activity. Format: YYYYMMDD
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * The date of the activity. Format: YYYYMMDD
     *
     * @param string $date
     *
     * @return self
     */
    public function setDate(string $date): self
    {
        $this->date = $date;
        return $this;
    }
    /**
     * gmtDate
     *
     * @return string
     */
    public function getGmtDate(): string
    {
        return $this->gmtDate;
    }
    /**
     * gmtDate
     *
     * @param string $gmtDate
     *
     * @return self
     */
    public function setGmtDate(string $gmtDate): self
    {
        $this->gmtDate = $gmtDate;
        return $this;
    }
    /**
     * gmtOffset
     *
     * @return string
     */
    public function getGmtOffset(): string
    {
        return $this->gmtOffset;
    }
    /**
     * gmtOffset
     *
     * @param string $gmtOffset
     *
     * @return self
     */
    public function setGmtOffset(string $gmtOffset): self
    {
        $this->gmtOffset = $gmtOffset;
        return $this;
    }
    /**
     * gmtTime
     *
     * @return string
     */
    public function getGmtTime(): string
    {
        return $this->gmtTime;
    }
    /**
     * gmtTime
     *
     * @param string $gmtTime
     *
     * @return self
     */
    public function setGmtTime(string $gmtTime): self
    {
        $this->gmtTime = $gmtTime;
        return $this;
    }
    /**
     * @return Location
     */
    public function getLocation(): Location
    {
        return $this->location;
    }
    /**
     * @param Location $location
     *
     * @return self
     */
    public function setLocation(Location $location): self
    {
        $this->location = $location;
        return $this;
    }
    /**
     * The container which has the current package status
     *
     * @return Status
     */
    public function getStatus(): Status
    {
        return $this->status;
    }
    /**
     * The container which has the current package status
     *
     * @param Status $status
     *
     * @return self
     */
    public function setStatus(Status $status): self
    {
        $this->status = $status;
        return $this;
    }
    /**
     * The time of the activity. Format: HHMMSS (24 hr)
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * The time of the activity. Format: HHMMSS (24 hr)
     *
     * @param string $time
     *
     * @return self
     */
    public function setTime(string $time): self
    {
        $this->time = $time;
        return $this;
    }
}