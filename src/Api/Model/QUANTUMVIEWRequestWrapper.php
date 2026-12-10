<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class QUANTUMVIEWRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for QuantumView request information.
     *
     * @var QuantumViewRequest
     */
    public QuantumViewRequest $quantumViewRequest;
    public function definedProperties(): array
    {
        return ['quantumViewRequest' => 'QuantumViewRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for QuantumView request information.
     *
     * @return QuantumViewRequest
     */
    public function getQuantumViewRequest(): QuantumViewRequest
    {
        return $this->quantumViewRequest;
    }
    /**
     * Container for QuantumView request information.
     *
     * @param QuantumViewRequest $quantumViewRequest
     *
     * @return self
     */
    public function setQuantumViewRequest(QuantumViewRequest $quantumViewRequest): self
    {
        $this->quantumViewRequest = $quantumViewRequest;
        return $this;
    }
}