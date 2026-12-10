<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentRequestReceiptSpecification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * ImageFormat Container.
     *
     * @var ReceiptSpecificationImageFormat
     */
    public ReceiptSpecificationImageFormat $imageFormat;
    public function definedProperties(): array
    {
        return ['imageFormat' => 'ImageFormat'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * ImageFormat Container.
     *
     * @return ReceiptSpecificationImageFormat
     */
    public function getImageFormat(): ReceiptSpecificationImageFormat
    {
        return $this->imageFormat;
    }
    /**
     * ImageFormat Container.
     *
     * @param ReceiptSpecificationImageFormat $imageFormat
     *
     * @return self
     */
    public function setImageFormat(ReceiptSpecificationImageFormat $imageFormat): self
    {
        $this->imageFormat = $imageFormat;
        return $this;
    }
}