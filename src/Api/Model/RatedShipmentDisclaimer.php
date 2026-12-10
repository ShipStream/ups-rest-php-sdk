<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RatedShipmentDisclaimer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code representing type of Disclaimer. Refer to the Appendix for possible code values.
     *
     * @var string
     */
    public string $code;
    /**
     * Disclaimer description. Please refer to Appendix for possible descriptions.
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
     * Code representing type of Disclaimer. Refer to the Appendix for possible code values.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code representing type of Disclaimer. Refer to the Appendix for possible code values.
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
     * Disclaimer description. Please refer to Appendix for possible descriptions.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Disclaimer description. Please refer to Appendix for possible descriptions.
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