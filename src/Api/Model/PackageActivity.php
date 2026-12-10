<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageActivity implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Date of package delivery activity. Date format: YYYYMMDD.
     *
     * @var string
     */
    public string $date;
    /**
     * Time of package delivery activity. Time format: HHMMSS
     *
     * @var string
     */
    public string $time;
    public function definedProperties(): array
    {
        return ['date' => 'Date', 'time' => 'Time'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Date of package delivery activity. Date format: YYYYMMDD.
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * Date of package delivery activity. Date format: YYYYMMDD.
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
     * Time of package delivery activity. Time format: HHMMSS
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * Time of package delivery activity. Time format: HHMMSS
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