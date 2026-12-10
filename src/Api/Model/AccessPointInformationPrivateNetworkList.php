<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointInformationPrivateNetworkList implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold the private network details.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<PrivateNetworkListPrivateNetwork>
     */
    public array $privateNetwork;
    public function definedProperties(): array
    {
        return ['privateNetwork' => 'PrivateNetwork'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold the private network details.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<PrivateNetworkListPrivateNetwork>
     */
    public function getPrivateNetwork(): array
    {
        return $this->privateNetwork;
    }
    /**
     * Container to hold the private network details.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<PrivateNetworkListPrivateNetwork> $privateNetwork
     *
     * @return self
     */
    public function setPrivateNetwork(array $privateNetwork): self
    {
        $this->privateNetwork = $privateNetwork;
        return $this;
    }
}