<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SecurityV1OauthTokenPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid values: authorization_code
     *
     * @var string
     */
    public string $grantType = 'authorization_code';
    /**
     * Authorization code from the UPS login system.
     *
     * @var string
     */
    public string $code;
    /**
     * Callback URL for the requesting application.
     *
     * @var string
     */
    public string $redirectUri;
    public function definedProperties(): array
    {
        return ['grantType' => 'grant_type', 'code' => 'code', 'redirectUri' => 'redirect_uri'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid values: authorization_code
     *
     * @return string
     */
    public function getGrantType(): string
    {
        return $this->grantType;
    }
    /**
     * Valid values: authorization_code
     *
     * @param string $grantType
     *
     * @return self
     */
    public function setGrantType(string $grantType): self
    {
        $this->grantType = $grantType;
        return $this;
    }
    /**
     * Authorization code from the UPS login system.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Authorization code from the UPS login system.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * Callback URL for the requesting application.
     *
     * @return string
     */
    public function getRedirectUri(): string
    {
        return $this->redirectUri;
    }
    /**
     * Callback URL for the requesting application.
     *
     * @param string $redirectUri
     *
     * @return self
     */
    public function setRedirectUri(string $redirectUri): self
    {
        $this->redirectUri = $redirectUri;
        return $this;
    }
}