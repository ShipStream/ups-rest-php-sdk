<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DeliveryInformation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The location where the package was dropped off. For example: 'Front Door'
     *
     * @var string
     */
    public string $location;
    /**
     * The individual who took possession of the package at delivery.
     *
     * @var string
     */
    public string $receivedBy;
    /**
     * Container with all the signature information associated to the package being delivered.
     *
     * @var Signature
     */
    public Signature $signature;
    public function definedProperties(): array
    {
        return ['location' => 'location', 'receivedBy' => 'receivedBy', 'signature' => 'signature'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The location where the package was dropped off. For example: 'Front Door'
     *
     * @return string
     */
    public function getLocation(): string
    {
        return $this->location;
    }
    /**
     * The location where the package was dropped off. For example: 'Front Door'
     *
     * @param string $location
     *
     * @return self
     */
    public function setLocation(string $location): self
    {
        $this->location = $location;
        return $this;
    }
    /**
     * The individual who took possession of the package at delivery.
     *
     * @return string
     */
    public function getReceivedBy(): string
    {
        return $this->receivedBy;
    }
    /**
     * The individual who took possession of the package at delivery.
     *
     * @param string $receivedBy
     *
     * @return self
     */
    public function setReceivedBy(string $receivedBy): self
    {
        $this->receivedBy = $receivedBy;
        return $this;
    }
    /**
     * Container with all the signature information associated to the package being delivered.
     *
     * @return Signature
     */
    public function getSignature(): Signature
    {
        return $this->signature;
    }
    /**
     * Container with all the signature information associated to the package being delivered.
     *
     * @param Signature $signature
     *
     * @return self
     */
    public function setSignature(Signature $signature): self
    {
        $this->signature = $signature;
        return $this;
    }
}