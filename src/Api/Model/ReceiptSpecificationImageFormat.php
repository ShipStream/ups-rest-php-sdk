<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ReceiptSpecificationImageFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Print code that determines the receipt format. Valid Codes are: EPL, SPL, ZPL and HTML.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of the receipt format code.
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
     * Print code that determines the receipt format. Valid Codes are: EPL, SPL, ZPL and HTML.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Print code that determines the receipt format. Valid Codes are: EPL, SPL, ZPL and HTML.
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
     * Description of the receipt format code.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of the receipt format code.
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