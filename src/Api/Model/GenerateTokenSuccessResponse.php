<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class GenerateTokenSuccessResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Expiration time for requested refresh token in seconds.
     *
     * @var string|null
     */
    public ?string $refreshTokenExpiresIn;
    /**
     * Status for requested refresh token.
     *
     * @var string|null
     */
    public ?string $refreshTokenStatus;
    /**
     * Type of requested access token
     *
     * @var string
     */
    public string $tokenType;
    /**
     * Issue time of requested token in milliseconds.
     *
     * @var string
     */
    public string $issuedAt;
    /**
     * Client id for requested token.
     *
     * @var string
     */
    public string $clientId;
    /**
     * Token to be used in API requests.
     *
     * @var string
     */
    public string $accessToken;
    /**
     * Refresh token to be used in refresh requests when obtaining new access token.
     *
     * @var string|null
     */
    public ?string $refreshToken;
    /**
     * Scope for requested token.
     *
     * @var string
     */
    public string $scope;
    /**
     * Time that refresh token was issued in milliseconds.
     *
     * @var string|null
     */
    public ?string $refreshTokenIssuedAt;
    /**
     * Expire time for requested token in seconds.
     *
     * @var string
     */
    public string $expiresIn;
    /**
     * Number of refreshes for requested token.
     *
     * @var string
     */
    public string $refreshCount;
    /**
     * Status for requested token.
     *
     * @var string
     */
    public string $status;
    public function definedProperties(): array
    {
        return ['refreshTokenExpiresIn' => 'refresh_token_expires_in', 'refreshTokenStatus' => 'refresh_token_status', 'tokenType' => 'token_type', 'issuedAt' => 'issued_at', 'clientId' => 'client_id', 'accessToken' => 'access_token', 'refreshToken' => 'refresh_token', 'scope' => 'scope', 'refreshTokenIssuedAt' => 'refresh_token_issued_at', 'expiresIn' => 'expires_in', 'refreshCount' => 'refresh_count', 'status' => 'status'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Expiration time for requested refresh token in seconds.
     *
     * @return string|null
     */
    public function getRefreshTokenExpiresIn(): ?string
    {
        return $this->refreshTokenExpiresIn ?? null;
    }
    /**
     * Expiration time for requested refresh token in seconds.
     *
     * @param string|null $refreshTokenExpiresIn
     *
     * @return self
     */
    public function setRefreshTokenExpiresIn(?string $refreshTokenExpiresIn): self
    {
        $this->refreshTokenExpiresIn = $refreshTokenExpiresIn;
        return $this;
    }
    /**
     * Status for requested refresh token.
     *
     * @return string|null
     */
    public function getRefreshTokenStatus(): ?string
    {
        return $this->refreshTokenStatus ?? null;
    }
    /**
     * Status for requested refresh token.
     *
     * @param string|null $refreshTokenStatus
     *
     * @return self
     */
    public function setRefreshTokenStatus(?string $refreshTokenStatus): self
    {
        $this->refreshTokenStatus = $refreshTokenStatus;
        return $this;
    }
    /**
     * Type of requested access token
     *
     * @return string
     */
    public function getTokenType(): string
    {
        return $this->tokenType;
    }
    /**
     * Type of requested access token
     *
     * @param string $tokenType
     *
     * @return self
     */
    public function setTokenType(string $tokenType): self
    {
        $this->tokenType = $tokenType;
        return $this;
    }
    /**
     * Issue time of requested token in milliseconds.
     *
     * @return string
     */
    public function getIssuedAt(): string
    {
        return $this->issuedAt;
    }
    /**
     * Issue time of requested token in milliseconds.
     *
     * @param string $issuedAt
     *
     * @return self
     */
    public function setIssuedAt(string $issuedAt): self
    {
        $this->issuedAt = $issuedAt;
        return $this;
    }
    /**
     * Client id for requested token.
     *
     * @return string
     */
    public function getClientId(): string
    {
        return $this->clientId;
    }
    /**
     * Client id for requested token.
     *
     * @param string $clientId
     *
     * @return self
     */
    public function setClientId(string $clientId): self
    {
        $this->clientId = $clientId;
        return $this;
    }
    /**
     * Token to be used in API requests.
     *
     * @return string
     */
    public function getAccessToken(): string
    {
        return $this->accessToken;
    }
    /**
     * Token to be used in API requests.
     *
     * @param string $accessToken
     *
     * @return self
     */
    public function setAccessToken(string $accessToken): self
    {
        $this->accessToken = $accessToken;
        return $this;
    }
    /**
     * Refresh token to be used in refresh requests when obtaining new access token.
     *
     * @return string|null
     */
    public function getRefreshToken(): ?string
    {
        return $this->refreshToken ?? null;
    }
    /**
     * Refresh token to be used in refresh requests when obtaining new access token.
     *
     * @param string|null $refreshToken
     *
     * @return self
     */
    public function setRefreshToken(?string $refreshToken): self
    {
        $this->refreshToken = $refreshToken;
        return $this;
    }
    /**
     * Scope for requested token.
     *
     * @return string
     */
    public function getScope(): string
    {
        return $this->scope;
    }
    /**
     * Scope for requested token.
     *
     * @param string $scope
     *
     * @return self
     */
    public function setScope(string $scope): self
    {
        $this->scope = $scope;
        return $this;
    }
    /**
     * Time that refresh token was issued in milliseconds.
     *
     * @return string|null
     */
    public function getRefreshTokenIssuedAt(): ?string
    {
        return $this->refreshTokenIssuedAt ?? null;
    }
    /**
     * Time that refresh token was issued in milliseconds.
     *
     * @param string|null $refreshTokenIssuedAt
     *
     * @return self
     */
    public function setRefreshTokenIssuedAt(?string $refreshTokenIssuedAt): self
    {
        $this->refreshTokenIssuedAt = $refreshTokenIssuedAt;
        return $this;
    }
    /**
     * Expire time for requested token in seconds.
     *
     * @return string
     */
    public function getExpiresIn(): string
    {
        return $this->expiresIn;
    }
    /**
     * Expire time for requested token in seconds.
     *
     * @param string $expiresIn
     *
     * @return self
     */
    public function setExpiresIn(string $expiresIn): self
    {
        $this->expiresIn = $expiresIn;
        return $this;
    }
    /**
     * Number of refreshes for requested token.
     *
     * @return string
     */
    public function getRefreshCount(): string
    {
        return $this->refreshCount;
    }
    /**
     * Number of refreshes for requested token.
     *
     * @param string $refreshCount
     *
     * @return self
     */
    public function setRefreshCount(string $refreshCount): self
    {
        $this->refreshCount = $refreshCount;
        return $this;
    }
    /**
     * Status for requested token.
     *
     * @return string
     */
    public function getStatus(): string
    {
        return $this->status;
    }
    /**
     * Status for requested token.
     *
     * @param string $status
     *
     * @return self
     */
    public function setStatus(string $status): self
    {
        $this->status = $status;
        return $this;
    }
}