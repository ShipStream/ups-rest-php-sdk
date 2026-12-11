<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestPackagePackageWeight implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Package weight. Set to 0 for package type of letters or envelops.
     *
     * @var string
     */
    public string $weight;
    public function definedProperties(): array
    {
        return ['weight' => 'Weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Package weight. Set to 0 for package type of letters or envelops.
     *
     * @return string
     */
    public function getWeight(): string
    {
        return $this->weight;
    }
    /**
     * Package weight. Set to 0 for package type of letters or envelops.
     *
     * @param string $weight
     *
     * @return self
     */
    public function setWeight(string $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}