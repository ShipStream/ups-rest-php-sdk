<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DeliveryDeliveryLocation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Information that specifies a physical location where package is delivered.
     *
     * @var DeliveryLocationAddressArtifactFormat
     */
    public DeliveryLocationAddressArtifactFormat $addressArtifactFormat;
    /**
     * Location Code for delivered package.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the location where package is delivered.
     *
     * @var string
     */
    public string $description;
    /**
     * The person who signed for the package.
     *
     * @var string
     */
    public string $signedForByName;
    public function definedProperties(): array
    {
        return ['addressArtifactFormat' => 'AddressArtifactFormat', 'code' => 'Code', 'description' => 'Description', 'signedForByName' => 'SignedForByName'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Information that specifies a physical location where package is delivered.
     *
     * @return DeliveryLocationAddressArtifactFormat
     */
    public function getAddressArtifactFormat(): DeliveryLocationAddressArtifactFormat
    {
        return $this->addressArtifactFormat;
    }
    /**
     * Information that specifies a physical location where package is delivered.
     *
     * @param DeliveryLocationAddressArtifactFormat $addressArtifactFormat
     *
     * @return self
     */
    public function setAddressArtifactFormat(DeliveryLocationAddressArtifactFormat $addressArtifactFormat): self
    {
        $this->addressArtifactFormat = $addressArtifactFormat;
        return $this;
    }
    /**
     * Location Code for delivered package.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Location Code for delivered package.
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
     * Description of the location where package is delivered.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the location where package is delivered.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * The person who signed for the package.
     *
     * @return string
     */
    public function getSignedForByName(): string
    {
        return $this->signedForByName;
    }
    /**
     * The person who signed for the package.
     *
     * @param string $signedForByName
     *
     * @return self
     */
    public function setSignedForByName(string $signedForByName): self
    {
        $this->signedForByName = $signedForByName;
        return $this;
    }
}