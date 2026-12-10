<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateResponseRate implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Rate Type Container.
     *
     * @var RateType
     */
    public RateType $type;
    /**
     * Factor Container.
     *
     * @var RateFactor
     */
    public RateFactor $factor;
    public function definedProperties(): array
    {
        return ['type' => 'Type', 'factor' => 'Factor'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Rate Type Container.
     *
     * @return RateType
     */
    public function getType(): RateType
    {
        return $this->type;
    }
    /**
     * Rate Type Container.
     *
     * @param RateType $type
     *
     * @return self
     */
    public function setType(RateType $type): self
    {
        $this->type = $type;
        return $this;
    }
    /**
     * Factor Container.
     *
     * @return RateFactor
     */
    public function getFactor(): RateFactor
    {
        return $this->factor;
    }
    /**
     * Factor Container.
     *
     * @param RateFactor $factor
     *
     * @return self
     */
    public function setFactor(RateFactor $factor): self
    {
        $this->factor = $factor;
        return $this;
    }
}