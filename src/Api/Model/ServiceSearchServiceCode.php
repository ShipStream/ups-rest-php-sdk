<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ServiceSearchServiceCode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code indicating the different services. Valid values are:
     * 01-Ground.
     * 02-Air.
     * 03-Express
     * 04-Standard
     * 05-International (Only avialable July 17)
     *
     * @var string
     */
    public string $code;
    public function definedProperties(): array
    {
        return ['code' => 'Code'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Code indicating the different services. Valid values are:
     * 01-Ground.
     * 02-Air.
     * 03-Express
     * 04-Standard
     * 05-International (Only avialable July 17)
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code indicating the different services. Valid values are:
     * 01-Ground.
     * 02-Air.
     * 03-Express
     * 04-Standard
     * 05-International (Only avialable July 17)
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
}