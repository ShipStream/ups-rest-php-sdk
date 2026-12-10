<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentDocuments implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * @var list<DocumentsImage>
     */
    public array $image;
    /**
     * PackingList Container.
     *
     * @var DocumentsPackingList
     */
    public DocumentsPackingList $packingList;
    public function definedProperties(): array
    {
        return ['image' => 'Image', 'packingList' => 'PackingList'];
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
     * PackingList Container.
     *
     * @return DocumentsPackingList
     */
    public function getPackingList(): DocumentsPackingList
    {
        return $this->packingList;
    }
    /**
     * PackingList Container.
     *
     * @param DocumentsPackingList $packingList
     *
     * @return self
     */
    public function setPackingList(DocumentsPackingList $packingList): self
    {
        $this->packingList = $packingList;
        return $this;
    }
}