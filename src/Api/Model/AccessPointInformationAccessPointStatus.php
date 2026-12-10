<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AccessPointInformationAccessPointStatus implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Valid status values are:
     * 01-Active-available
     * 06-Suspended
     * 07-Active-unavailable
     * 08-Terminated
     *
     * @var string
     */
    public string $code;
    /**
     * Description of status code.
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Valid status values are:
     * 01-Active-available
     * 06-Suspended
     * 07-Active-unavailable
     * 08-Terminated
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Valid status values are:
     * 01-Active-available
     * 06-Suspended
     * 07-Active-unavailable
     * 08-Terminated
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
     * Description of status code.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of status code.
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
}