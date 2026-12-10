<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DocumentsPackingList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * PackingList ShipFrom Container.
     *
     * @var PackingListShipFrom
     */
    public PackingListShipFrom $shipFrom;
    /**
     * PackingList ShipTo Container.
     *
     * @var PackingListShipTo
     */
    public PackingListShipTo $shipTo;
    /**
     * @var list<PackingListReference>
     */
    public array $reference;
    /**
     * HandlingUnit Container.
     *
     * @var PackingListHandlingUnit
     */
    public PackingListHandlingUnit $handlingUnit;
    public function definedProperties(): array
    {
        return ['shipFrom' => 'ShipFrom', 'shipTo' => 'ShipTo', 'reference' => 'Reference', 'handlingUnit' => 'HandlingUnit'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * PackingList ShipFrom Container.
     *
     * @return PackingListShipFrom
     */
    public function getShipFrom(): PackingListShipFrom
    {
        return $this->shipFrom;
    }
    /**
     * PackingList ShipFrom Container.
     *
     * @param PackingListShipFrom $shipFrom
     *
     * @return self
     */
    public function setShipFrom(PackingListShipFrom $shipFrom): self
    {
        $this->shipFrom = $shipFrom;
        return $this;
    }
    /**
     * PackingList ShipTo Container.
     *
     * @return PackingListShipTo
     */
    public function getShipTo(): PackingListShipTo
    {
        return $this->shipTo;
    }
    /**
     * PackingList ShipTo Container.
     *
     * @param PackingListShipTo $shipTo
     *
     * @return self
     */
    public function setShipTo(PackingListShipTo $shipTo): self
    {
        $this->shipTo = $shipTo;
        return $this;
    }
    /**
     * @return list<PackingListReference>
     */
    public function getReference(): array
    {
        return $this->reference;
    }
    /**
     * @param list<PackingListReference> $reference
     *
     * @return self
     */
    public function setReference(array $reference): self
    {
        $this->reference = $reference;
        return $this;
    }
    /**
     * HandlingUnit Container.
     *
     * @return PackingListHandlingUnit
     */
    public function getHandlingUnit(): PackingListHandlingUnit
    {
        return $this->handlingUnit;
    }
    /**
     * HandlingUnit Container.
     *
     * @param PackingListHandlingUnit $handlingUnit
     *
     * @return self
     */
    public function setHandlingUnit(PackingListHandlingUnit $handlingUnit): self
    {
        $this->handlingUnit = $handlingUnit;
        return $this;
    }
}