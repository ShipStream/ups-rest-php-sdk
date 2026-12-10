<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DeliveryCOD implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * COD Amount container.
     *
     * @var CODCODAmount
     */
    public CODCODAmount $cODAmount;
    public function definedProperties(): array
    {
        return ['cODAmount' => 'CODAmount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * COD Amount container.
     *
     * @return CODCODAmount
     */
    public function getCODAmount(): CODCODAmount
    {
        return $this->cODAmount;
    }
    /**
     * COD Amount container.
     *
     * @param CODCODAmount $cODAmount
     *
     * @return self
     */
    public function setCODAmount(CODCODAmount $cODAmount): self
    {
        $this->cODAmount = $cODAmount;
        return $this;
    }
}