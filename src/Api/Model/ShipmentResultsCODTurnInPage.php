<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsCODTurnInPage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The container of the image for COD Turn In Page.
     *
     * @var CODTurnInPageImage
     */
    public CODTurnInPageImage $image;
    public function definedProperties(): array
    {
        return ['image' => 'Image'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The container of the image for COD Turn In Page.
     *
     * @return CODTurnInPageImage
     */
    public function getImage(): CODTurnInPageImage
    {
        return $this->image;
    }
    /**
     * The container of the image for COD Turn In Page.
     *
     * @param CODTurnInPageImage $image
     *
     * @return self
     */
    public function setImage(CODTurnInPageImage $image): self
    {
        $this->image = $image;
        return $this;
    }
}