<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipFromTaxIDType implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Company's tax Identification type.  Valid values: EIN, DNS, and FGN.
     * Applies to EEI form only.
     *
     * @var string
     */
    public string $code;
    /**
     * Description of TaxID submitted.  Applies to EEI form only.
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
     * Company's tax Identification type.  Valid values: EIN, DNS, and FGN.
     * Applies to EEI form only.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Company's tax Identification type.  Valid values: EIN, DNS, and FGN.
     * Applies to EEI form only.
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
     * Description of TaxID submitted.  Applies to EEI form only.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of TaxID submitted.  Applies to EEI form only.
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