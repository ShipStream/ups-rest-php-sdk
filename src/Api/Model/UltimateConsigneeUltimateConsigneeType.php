<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class UltimateConsigneeUltimateConsigneeType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Ultimate Consignee Type Code.   Applicable for EEI form only.
     * 
     * Valid values:
     * D =  Direct Consumer
     * G = Government Entity
     * R = Reseller
     * O = Other/Unknown
     *
     * @var string
     */
    public string $code;
    /**
     * Ultimate Consignee Type Description.  Applicable for EEI form only.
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
     * Ultimate Consignee Type Code.   Applicable for EEI form only.
     *
     * Valid values:
     * D =  Direct Consumer
     * G = Government Entity
     * R = Reseller
     * O = Other/Unknown
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Ultimate Consignee Type Code.   Applicable for EEI form only.
     *
     * Valid values:
     * D =  Direct Consumer
     * G = Government Entity
     * R = Reseller
     * O = Other/Unknown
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
     * Ultimate Consignee Type Description.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Ultimate Consignee Type Description.  Applicable for EEI form only.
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