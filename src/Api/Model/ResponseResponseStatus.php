<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ResponseResponseStatus implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Identifies the success or failure of the transaction.
     * 1 = Successful
     *
     * @var string
     */
    public string $code;
    /**
     * Describes Response Status Code.Returns text of "Success".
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
     * Identifies the success or failure of the transaction.
     * 1 = Successful
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Identifies the success or failure of the transaction.
     * 1 = Successful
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
     * Describes Response Status Code.Returns text of "Success".
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Describes Response Status Code.Returns text of "Success".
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