<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class QUANTUMVIEWResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for QuantumView response information.
     *
     * @var QuantumViewResponse
     */
    public QuantumViewResponse $quantumViewResponse;
    public function definedProperties(): array
    {
        return ['quantumViewResponse' => 'QuantumViewResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for QuantumView response information.
     *
     * @return QuantumViewResponse
     */
    public function getQuantumViewResponse(): QuantumViewResponse
    {
        return $this->quantumViewResponse;
    }
    /**
     * Container for QuantumView response information.
     *
     * @param QuantumViewResponse $quantumViewResponse
     *
     * @return self
     */
    public function setQuantumViewResponse(QuantumViewResponse $quantumViewResponse): self
    {
        $this->quantumViewResponse = $quantumViewResponse;
        return $this;
    }
}