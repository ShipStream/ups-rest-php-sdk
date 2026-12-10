<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class OverSeasLegValue implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dimensions Value Cube Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @var ValueCube
     */
    public ValueCube $cube;
    /**
     * Dimensions Value CWT Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @var ValueCWT
     */
    public ValueCWT $cWT;
    public function definedProperties(): array
    {
        return ['cube' => 'Cube', 'cWT' => 'CWT'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dimensions Value Cube Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @return ValueCube
     */
    public function getCube(): ValueCube
    {
        return $this->cube;
    }
    /**
     * Dimensions Value Cube Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @param ValueCube $cube
     *
     * @return self
     */
    public function setCube(ValueCube $cube): self
    {
        $this->cube = $cube;
        return $this;
    }
    /**
     * Dimensions Value CWT Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @return ValueCWT
     */
    public function getCWT(): ValueCWT
    {
        return $this->cWT;
    }
    /**
     * Dimensions Value CWT Container.
     * Request should contain PricerPerCubicFoot, PricerPerCWT, or both.
     *
     * @param ValueCWT $cWT
     *
     * @return self
     */
    public function setCWT(ValueCWT $cWT): self
    {
        $this->cWT = $cWT;
        return $this;
    }
}