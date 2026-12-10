<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupRateResponseWeekendServiceTerritory implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Saturday and subversion greater or equal to 2007. Valid Values:
     * - Y = Saturday WST
     * - N = Non-Saturday WST
     * 
     *
     * @var string
     */
    public string $satWST;
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Sunday and subversion greater or equal to 2007. Valid Values:
     * - Y = Sunday WST
     * - N = Non-Sunday WST
     * 
     *
     * @var string
     */
    public string $sunWST;
    public function definedProperties(): array
    {
        return ['satWST' => 'SatWST', 'sunWST' => 'SunWST'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Saturday and subversion greater or equal to 2007. Valid Values:
     * - Y = Saturday WST
     * - N = Non-Saturday WST
     *
     * @return string
     */
    public function getSatWST(): string
    {
        return $this->satWST;
    }
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Saturday and subversion greater or equal to 2007. Valid Values:
     * - Y = Saturday WST
     * - N = Non-Saturday WST
     *
     * @param string $satWST
     *
     * @return self
     */
    public function setSatWST(string $satWST): self
    {
        $this->satWST = $satWST;
        return $this;
    }
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Sunday and subversion greater or equal to 2007. Valid Values:
     * - Y = Sunday WST
     * - N = Non-Sunday WST
     *
     * @return string
     */
    public function getSunWST(): string
    {
        return $this->sunWST;
    }
    /**
     * Indicates if the pickup address qualifies for WST (Weekend Service Territory). Returned if the pickup date is Sunday and subversion greater or equal to 2007. Valid Values:
     * - Y = Sunday WST
     * - N = Non-Sunday WST
     *
     * @param string $sunWST
     *
     * @return self
     */
    public function setSunWST(string $sunWST): self
    {
        $this->sunWST = $sunWST;
        return $this;
    }
}