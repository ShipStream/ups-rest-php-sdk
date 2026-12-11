<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsDocuments implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<DocumentsImage>
     */
    public array $image;
    /**
     * @var list<DocumentsForms>
     */
    public array $forms;
    public function definedProperties(): array
    {
        return ['image' => 'Image', 'forms' => 'Forms'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * @return list<DocumentsImage>
     */
    public function getImage(): array
    {
        return $this->image;
    }
    /**
     * @param list<DocumentsImage> $image
     *
     * @return self
     */
    public function setImage(array $image): self
    {
        $this->image = $image;
        return $this;
    }
    /**
     * @return list<DocumentsForms>
     */
    public function getForms(): array
    {
        return $this->forms;
    }
    /**
     * @param list<DocumentsForms> $forms
     *
     * @return self
     */
    public function setForms(array $forms): self
    {
        $this->forms = $forms;
        return $this;
    }
}