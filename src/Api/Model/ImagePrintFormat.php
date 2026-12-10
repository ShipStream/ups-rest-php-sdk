<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ImagePrintFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Print Format of the image contained in Documents Image.
     * Valid values:
     * 01 � Laser
     * 02 - Thermal
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the print format of the image contained in Documents Image.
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
     * Print Format of the image contained in Documents Image.
     * Valid values:
     * 01 � Laser
     * 02 - Thermal
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Print Format of the image contained in Documents Image.
     * Valid values:
     * 01 � Laser
     * 02 - Thermal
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
     * Description of the print format of the image contained in Documents Image.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the print format of the image contained in Documents Image.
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