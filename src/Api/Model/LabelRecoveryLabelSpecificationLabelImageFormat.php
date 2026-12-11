<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LabelRecoveryLabelSpecificationLabelImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * File type that the label is to be generated in. Valid values are:
     * - GIF -- label is in HTML format.
     * - PDF -- label is in PDF format.
     * - ZPL -- Thermal label in ZPL format.
     * - EPL -- Thermal label in EPL2 format.
     * - SPL -- Thermal label in SPL format.
     * 
     * Default is GIF
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the label image format code.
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
     * File type that the label is to be generated in. Valid values are:
     * - GIF -- label is in HTML format.
     * - PDF -- label is in PDF format.
     * - ZPL -- Thermal label in ZPL format.
     * - EPL -- Thermal label in EPL2 format.
     * - SPL -- Thermal label in SPL format.
     *
     * Default is GIF
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * File type that the label is to be generated in. Valid values are:
     * - GIF -- label is in HTML format.
     * - PDF -- label is in PDF format.
     * - ZPL -- Thermal label in ZPL format.
     * - EPL -- Thermal label in EPL2 format.
     * - SPL -- Thermal label in SPL format.
     *
     * Default is GIF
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
     * Description of the label image format code.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the label image format code.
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