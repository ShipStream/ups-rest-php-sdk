<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DryIceWeightUnitOfMeasurement implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * DryIce weight unit of measurement code. Valid values:
     * - 00 = KG (Metric Unit of Measurements) or KGS
     * - 01 = LB (English Unit of Measurements) or LBS  The following values are valid : 00, 01, KG, KGS, LBS.
     * 
     *
     * @var string
     */
    public string $code;
    /**
     * Description for unit of measurement for Dry Ice Weight.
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
     * DryIce weight unit of measurement code. Valid values:
     * - 00 = KG (Metric Unit of Measurements) or KGS
     * - 01 = LB (English Unit of Measurements) or LBS  The following values are valid : 00, 01, KG, KGS, LBS.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * DryIce weight unit of measurement code. Valid values:
     * - 00 = KG (Metric Unit of Measurements) or KGS
     * - 01 = LB (English Unit of Measurements) or LBS  The following values are valid : 00, 01, KG, KGS, LBS.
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
     * Description for unit of measurement for Dry Ice Weight.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description for unit of measurement for Dry Ice Weight.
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