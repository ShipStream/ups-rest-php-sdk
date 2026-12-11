<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Status implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The current status code.
     *
     * @var string|null
     */
    public ?string $code;
    /**
     * The current status description. Note that this field will be translated based on the locale provided in the request.
     *
     * @var string|null
     */
    public ?string $description;
    /**
     * The current status in simplified text. This is a supplementary description providing additional information on the status of the package. Note that this field will be translated based on the locale provided in the request.
     *
     * @var string
     */
    public string $simplifiedTextDescription;
    /**
     * The activity package detail status code see API Codes for possible values.
     *
     * @var string
     */
    public string $statusCode;
    /**
     * The activity status type.
     *
     * @var string
     */
    public string $type;
    public function definedProperties(): array
    {
        return ['code' => 'code', 'description' => 'description', 'simplifiedTextDescription' => 'simplifiedTextDescription', 'statusCode' => 'statusCode', 'type' => 'type'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The current status code.
     *
     * @return string|null
     */
    public function getCode(): ?string
    {
        return $this->code ?? null;
    }
    /**
     * The current status code.
     *
     * @param string|null $code
     *
     * @return self
     */
    public function setCode(?string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * The current status description. Note that this field will be translated based on the locale provided in the request.
     *
     * @return string|null
     */
    public function getDescription(): ?string
    {
        return $this->description ?? null;
    }
    /**
     * The current status description. Note that this field will be translated based on the locale provided in the request.
     *
     * @param string|null $description
     *
     * @return self
     */
    public function setDescription(?string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * The current status in simplified text. This is a supplementary description providing additional information on the status of the package. Note that this field will be translated based on the locale provided in the request.
     *
     * @return string
     */
    public function getSimplifiedTextDescription(): string
    {
        return $this->simplifiedTextDescription;
    }
    /**
     * The current status in simplified text. This is a supplementary description providing additional information on the status of the package. Note that this field will be translated based on the locale provided in the request.
     *
     * @param string $simplifiedTextDescription
     *
     * @return self
     */
    public function setSimplifiedTextDescription(string $simplifiedTextDescription): self
    {
        $this->simplifiedTextDescription = $simplifiedTextDescription;
        return $this;
    }
    /**
     * The activity package detail status code see API Codes for possible values.
     *
     * @return string
     */
    public function getStatusCode(): string
    {
        return $this->statusCode;
    }
    /**
     * The activity package detail status code see API Codes for possible values.
     *
     * @param string $statusCode
     *
     * @return self
     */
    public function setStatusCode(string $statusCode): self
    {
        $this->statusCode = $statusCode;
        return $this;
    }
    /**
     * The activity status type.
     *
     * @return string
     */
    public function getType(): string
    {
        return $this->type;
    }
    /**
     * The activity status type.
     *
     * @param string $type
     *
     * @return self
     */
    public function setType(string $type): self
    {
        $this->type = $type;
        return $this;
    }
}