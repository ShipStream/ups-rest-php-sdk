<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ExceptionActivityLocation implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Information that specifies a physical location where package delivery activity occurs.
     *
     * @var ActivityLocationAddressArtifactFormat
     */
    public ActivityLocationAddressArtifactFormat $addressArtifactFormat;
    public function definedProperties(): array
    {
        return ['addressArtifactFormat' => 'AddressArtifactFormat'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Information that specifies a physical location where package delivery activity occurs.
     *
     * @return ActivityLocationAddressArtifactFormat
     */
    public function getAddressArtifactFormat(): ActivityLocationAddressArtifactFormat
    {
        return $this->addressArtifactFormat;
    }
    /**
     * Information that specifies a physical location where package delivery activity occurs.
     *
     * @param ActivityLocationAddressArtifactFormat $addressArtifactFormat
     *
     * @return self
     */
    public function setAddressArtifactFormat(ActivityLocationAddressArtifactFormat $addressArtifactFormat): self
    {
        $this->addressArtifactFormat = $addressArtifactFormat;
        return $this;
    }
}