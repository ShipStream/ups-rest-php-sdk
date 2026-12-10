<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestService implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * For addition information, refer to the Service Codes table in the Appendix.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the service code. Examples are Next Day Air, Worldwide Express, and Ground.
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
     * For addition information, refer to the Service Codes table in the Appendix.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * For addition information, refer to the Service Codes table in the Appendix.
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
     * Description of the service code. Examples are Next Day Air, Worldwide Express, and Ground.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the service code. Examples are Next Day Air, Worldwide Express, and Ground.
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