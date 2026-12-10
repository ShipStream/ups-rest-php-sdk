<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelResultsForm implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container tag for the International Forms image.
     *
     * @var LRFormImage
     */
    public LRFormImage $image;
    public function definedProperties(): array
    {
        return ['image' => 'Image'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container tag for the International Forms image.
     *
     * @return LRFormImage
     */
    public function getImage(): LRFormImage
    {
        return $this->image;
    }
    /**
     * Container tag for the International Forms image.
     *
     * @param LRFormImage $image
     *
     * @return self
     */
    public function setImage(LRFormImage $image): self
    {
        $this->image = $image;
        return $this;
    }
}