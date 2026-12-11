<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Errors implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Error Code
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the error.
     *
     * @var string
     */
    public string $description;
    /**
     * Consumer tailored error message.
     *
     * @var string
     */
    public string $message;
    /**
     * The value that caused the error.
     *
     * @var string
     */
    public string $value;
    /**
     * The path to the field causing the error, as returned from the backend services.
     *
     * @var string
     */
    public string $field;
    public function definedProperties(): array
    {
        return ['code' => 'code', 'description' => 'description', 'message' => 'message', 'value' => 'value', 'field' => 'field'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Error Code
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Error Code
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
     * Description of the error.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the error.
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
     * Consumer tailored error message.
     *
     * @return string
     */
    public function getMessage(): string
    {
        return $this->message;
    }
    /**
     * Consumer tailored error message.
     *
     * @param string $message
     *
     * @return self
     */
    public function setMessage(string $message): self
    {
        $this->message = $message;
        return $this;
    }
    /**
     * The value that caused the error.
     *
     * @return string
     */
    public function getValue(): string
    {
        return $this->value;
    }
    /**
     * The value that caused the error.
     *
     * @param string $value
     *
     * @return self
     */
    public function setValue(string $value): self
    {
        $this->value = $value;
        return $this;
    }
    /**
     * The path to the field causing the error, as returned from the backend services.
     *
     * @return string
     */
    public function getField(): string
    {
        return $this->field;
    }
    /**
     * The path to the field causing the error, as returned from the backend services.
     *
     * @param string $field
     *
     * @return self
     */
    public function setField(string $field): self
    {
        $this->field = $field;
        return $this;
    }
}