<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class BusinessClassificationListBusinessClassification implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Business Classification code of UPS Access Point. Please refer to appendix D for a list of business classification.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of business classification.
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
     * Business Classification code of UPS Access Point. Please refer to appendix D for a list of business classification.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Business Classification code of UPS Access Point. Please refer to appendix D for a list of business classification.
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
     * Description of business classification.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of business classification.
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