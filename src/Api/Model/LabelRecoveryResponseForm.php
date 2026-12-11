<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryResponseForm implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container tag for the International Forms image.
     *
     * @var LabelRecoveryFormImage
     */
    public LabelRecoveryFormImage $image;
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
     * @return LabelRecoveryFormImage
     */
    public function getImage(): LabelRecoveryFormImage
    {
        return $this->image;
    }
    /**
     * Container tag for the International Forms image.
     *
     * @param LabelRecoveryFormImage $image
     *
     * @return self
     */
    public function setImage(LabelRecoveryFormImage $image): self
    {
        $this->image = $image;
        return $this;
    }
}