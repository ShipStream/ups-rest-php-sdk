<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DangerousGoodsTransportationMode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The code associated with the transportation mode for the dangerous goods.
     *
     * @var string
     */
    public string $code;
    /**
     * A text description of the code for the transportation mode associated with the dangerous goods.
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
     * The code associated with the transportation mode for the dangerous goods.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The code associated with the transportation mode for the dangerous goods.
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
     * A text description of the code for the transportation mode associated with the dangerous goods.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * A text description of the code for the transportation mode associated with the dangerous goods.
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