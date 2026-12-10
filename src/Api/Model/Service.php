<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Service implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The service name code.
     *
     * @var string
     */
    public string $code;
    /**
     * The service name description. Note that this field will be translated based on the locale provided in the request.
     *
     * @var string
     */
    public string $description;
    /**
     * levelCode
     *
     * @var string
     */
    public string $levelCode;
    public function definedProperties(): array
    {
        return ['code' => 'code', 'description' => 'description', 'levelCode' => 'levelCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The service name code.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The service name code.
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
     * The service name description. Note that this field will be translated based on the locale provided in the request.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * The service name description. Note that this field will be translated based on the locale provided in the request.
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
     * levelCode
     *
     * @return string
     */
    public function getLevelCode(): string
    {
        return $this->levelCode;
    }
    /**
     * levelCode
     *
     * @param string $levelCode
     *
     * @return self
     */
    public function setLevelCode(string $levelCode): self
    {
        $this->levelCode = $levelCode;
        return $this;
    }
}