<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryResponseHighValueReport implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container tag for the High Value Report image.
     *
     * @var HighValueReportImage
     */
    public HighValueReportImage $image;
    public function definedProperties(): array
    {
        return ['image' => 'Image'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container tag for the High Value Report image.
     *
     * @return HighValueReportImage
     */
    public function getImage(): HighValueReportImage
    {
        return $this->image;
    }
    /**
     * Container tag for the High Value Report image.
     *
     * @param HighValueReportImage $image
     *
     * @return self
     */
    public function setImage(HighValueReportImage $image): self
    {
        $this->image = $image;
        return $this;
    }
}