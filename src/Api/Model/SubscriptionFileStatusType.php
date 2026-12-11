<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubscriptionFileStatusType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Status types of subscription file. Valid values:
     * - R – Read
     * - U - Unread
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description of a subscription file.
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
     * Status types of subscription file. Valid values:
     * - R – Read
     * - U - Unread
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Status types of subscription file. Valid values:
     * - R – Read
     * - U - Unread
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
     * Description of a subscription file.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of a subscription file.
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