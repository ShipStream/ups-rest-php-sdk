<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SecurityV1OauthRefreshPostBody implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid values: refresh_token
     *
     * @var string
     */
    public string $grantType = 'refresh_token';
    /**
     * Refresh token from GenerateToken operation
     *
     * @var string
     */
    public string $refreshToken;
    public function definedProperties(): array
    {
        return ['grantType' => 'grant_type', 'refreshToken' => 'refresh_token'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid values: refresh_token
     *
     * @return string
     */
    public function getGrantType(): string
    {
        return $this->grantType;
    }
    /**
     * Valid values: refresh_token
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
     * Refresh token from GenerateToken operation
     *
     * @return string
     */
    public function getRefreshToken(): string
    {
        return $this->refreshToken;
    }
    /**
     * Refresh token from GenerateToken operation
     *
     * @param string $refreshToken
     *
     * @return self
     */
    public function setRefreshToken(string $refreshToken): self
    {
        $this->refreshToken = $refreshToken;
        return $this;
    }
}