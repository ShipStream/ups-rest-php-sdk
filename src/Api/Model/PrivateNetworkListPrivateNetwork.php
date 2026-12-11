<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PrivateNetworkListPrivateNetwork implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Value of networkID.
     *
     * @var string
     */
    public string $networkID;
    /**
     * Description of the Network.
     *
     * @var string
     */
    public string $networkDescription;
    public function definedProperties(): array
    {
        return ['networkID' => 'NetworkID', 'networkDescription' => 'NetworkDescription'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Value of networkID.
     *
     * @return string
     */
    public function getNetworkID(): string
    {
        return $this->networkID;
    }
    /**
     * Value of networkID.
     *
     * @param string $networkID
     *
     * @return self
     */
    public function setNetworkID(string $networkID): self
    {
        $this->networkID = $networkID;
        return $this;
    }
    /**
     * Description of the Network.
     *
     * @return string
     */
    public function getNetworkDescription(): string
    {
        return $this->networkDescription;
    }
    /**
     * Description of the Network.
     *
     * @param string $networkDescription
     *
     * @return self
     */
    public function setNetworkDescription(string $networkDescription): self
    {
        $this->networkDescription = $networkDescription;
        return $this;
    }
}