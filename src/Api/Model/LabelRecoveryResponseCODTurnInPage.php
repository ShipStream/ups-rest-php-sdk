<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryResponseCODTurnInPage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for COD Turnin Page Image.
     *
     * @var LRCODTurnInPageImage
     */
    public LRCODTurnInPageImage $image;
    public function definedProperties(): array
    {
        return ['image' => 'Image'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for COD Turnin Page Image.
     *
     * @return LRCODTurnInPageImage
     */
    public function getImage(): LRCODTurnInPageImage
    {
        return $this->image;
    }
    /**
     * Container for COD Turnin Page Image.
     *
     * @param LRCODTurnInPageImage $image
     *
     * @return self
     */
    public function setImage(LRCODTurnInPageImage $image): self
    {
        $this->image = $image;
        return $this;
    }
}