<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestPackageServiceOptionsCOD implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The code associated with the type of COD. Valid values:
     * 1 - Regular COD
     * 2 - Express COD
     * 3 - Tagless COD
     *
     * @var string
     */
    public string $cODCode;
    /**
     * COD Amount container.
     *
     * @var CODCODAmount
     */
    public CODCODAmount $cODAmount;
    public function definedProperties(): array
    {
        return ['cODCode' => 'CODCode', 'cODAmount' => 'CODAmount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The code associated with the type of COD. Valid values:
     * 1 - Regular COD
     * 2 - Express COD
     * 3 - Tagless COD
     *
     * @return string
     */
    public function getCODCode(): string
    {
        return $this->cODCode;
    }
    /**
     * The code associated with the type of COD. Valid values:
     * 1 - Regular COD
     * 2 - Express COD
     * 3 - Tagless COD
     *
     * @param string $cODCode
     *
     * @return self
     */
    public function setCODCode(string $cODCode): self
    {
        $this->cODCode = $cODCode;
        return $this;
    }
    /**
     * COD Amount container.
     *
     * @return CODCODAmount
     */
    public function getCODAmount(): CODCODAmount
    {
        return $this->cODAmount;
    }
    /**
     * COD Amount container.
     *
     * @param CODCODAmount $cODAmount
     *
     * @return self
     */
    public function setCODAmount(CODCODAmount $cODAmount): self
    {
        $this->cODAmount = $cODAmount;
        return $this;
    }
}