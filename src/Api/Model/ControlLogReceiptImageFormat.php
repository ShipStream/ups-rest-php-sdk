<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ControlLogReceiptImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code for the type of Graphic Image for the High Value Report.
     * 
     * Valid values:
     * - EPL = EPL2 (when user requests label in EPL2 format)
     * - SPL = SPL (when user requests label in SPL format)
     * - ZPL = ZPL (when user requests label in ZPL format)
     * - HTML= HTML (when user requests label in HTML format)
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the format code.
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
     * Code for the type of Graphic Image for the High Value Report.
     *
     * Valid values:
     * - EPL = EPL2 (when user requests label in EPL2 format)
     * - SPL = SPL (when user requests label in SPL format)
     * - ZPL = ZPL (when user requests label in ZPL format)
     * - HTML= HTML (when user requests label in HTML format)
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code for the type of Graphic Image for the High Value Report.
     *
     * Valid values:
     * - EPL = EPL2 (when user requests label in EPL2 format)
     * - SPL = SPL (when user requests label in SPL format)
     * - ZPL = ZPL (when user requests label in ZPL format)
     * - HTML= HTML (when user requests label in HTML format)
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
     * Description of the format code.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the format code.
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