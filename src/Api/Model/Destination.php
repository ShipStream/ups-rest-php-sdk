<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Destination implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * It is an HTTP-based callback end point that is exposed by the client to receive event notification. This endpoint must be operational arround the clock to ensure no event notifications are missed.
     * If this endpoint is not continuously available, incoming events will be lost.
     * 
     *
     * @var string
     */
    public string $url;
    /**
     * It is an open-entry field that indicates type of credentials supported by the client.
     *
     * @var string
     */
    public string $credentialType;
    /**
     * It is an opaque string meant for client authentication. If for any reason this credential changes then any event notification will fail until a new subscription is made.
     *
     * @var string
     */
    public string $credential;
    public function definedProperties(): array
    {
        return ['url' => 'url', 'credentialType' => 'credentialType', 'credential' => 'credential'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * It is an HTTP-based callback end point that is exposed by the client to receive event notification. This endpoint must be operational arround the clock to ensure no event notifications are missed.
     * If this endpoint is not continuously available, incoming events will be lost.
     *
     * @return string
     */
    public function getUrl(): string
    {
        return $this->url;
    }
    /**
     * It is an HTTP-based callback end point that is exposed by the client to receive event notification. This endpoint must be operational arround the clock to ensure no event notifications are missed.
     * If this endpoint is not continuously available, incoming events will be lost.
     *
     * @param string $url
     *
     * @return self
     */
    public function setUrl(string $url): self
    {
        $this->url = $url;
        return $this;
    }
    /**
     * It is an open-entry field that indicates type of credentials supported by the client.
     *
     * @return string
     */
    public function getCredentialType(): string
    {
        return $this->credentialType;
    }
    /**
     * It is an open-entry field that indicates type of credentials supported by the client.
     *
     * @param string $credentialType
     *
     * @return self
     */
    public function setCredentialType(string $credentialType): self
    {
        $this->credentialType = $credentialType;
        return $this;
    }
    /**
     * It is an opaque string meant for client authentication. If for any reason this credential changes then any event notification will fail until a new subscription is made.
     *
     * @return string
     */
    public function getCredential(): string
    {
        return $this->credential;
    }
    /**
     * It is an opaque string meant for client authentication. If for any reason this credential changes then any event notification will fail until a new subscription is made.
     *
     * @param string $credential
     *
     * @return self
     */
    public function setCredential(string $credential): self
    {
        $this->credential = $credential;
        return $this;
    }
}