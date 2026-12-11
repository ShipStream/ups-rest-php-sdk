<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationSpecialInstructions implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Walking directions, last 50 feet.
     *
     * @var string
     */
    public string $segment;
    public function definedProperties(): array
    {
        return ['segment' => 'Segment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Walking directions, last 50 feet.
     *
     * @return string
     */
    public function getSegment(): string
    {
        return $this->segment;
    }
    /**
     * Walking directions, last 50 feet.
     *
     * @param string $segment
     *
     * @return self
     */
    public function setSegment(string $segment): self
    {
        $this->segment = $segment;
        return $this;
    }
}