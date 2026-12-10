<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CODTurnInPageImageImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Format code of the generated COD Turn In Page.
     * 
     * Valid values:
     * - HTML = HTML format.
     * 
     * Only HTML format is supported for COD Turn In Page.
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the form image format code.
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
     * Format code of the generated COD Turn In Page.
     *
     * Valid values:
     * - HTML = HTML format.
     *
     * Only HTML format is supported for COD Turn In Page.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Format code of the generated COD Turn In Page.
     *
     * Valid values:
     * - HTML = HTML format.
     *
     * Only HTML format is supported for COD Turn In Page.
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
     * Description of the form image format code.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the form image format code.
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