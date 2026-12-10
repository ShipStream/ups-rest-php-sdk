<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DropLocationLocationImage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Secure URL for Location Image.
     *
     * @var string
     */
    public string $secureURL;
    /**
     * Non Secure URL for Location Image.
     *
     * @var string
     */
    public string $nonSecureURL;
    public function definedProperties(): array
    {
        return ['secureURL' => 'SecureURL', 'nonSecureURL' => 'NonSecureURL'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Secure URL for Location Image.
     *
     * @return string
     */
    public function getSecureURL(): string
    {
        return $this->secureURL;
    }
    /**
     * Secure URL for Location Image.
     *
     * @param string $secureURL
     *
     * @return self
     */
    public function setSecureURL(string $secureURL): self
    {
        $this->secureURL = $secureURL;
        return $this;
    }
    /**
     * Non Secure URL for Location Image.
     *
     * @return string
     */
    public function getNonSecureURL(): string
    {
        return $this->nonSecureURL;
    }
    /**
     * Non Secure URL for Location Image.
     *
     * @param string $nonSecureURL
     *
     * @return self
     */
    public function setNonSecureURL(string $nonSecureURL): self
    {
        $this->nonSecureURL = $nonSecureURL;
        return $this;
    }
}