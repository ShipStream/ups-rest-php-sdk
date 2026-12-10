<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class EEIFilingOptionUPSFiled implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for POA.  Applicable for EEI form.
     *
     * @var UPSFiledPOA
     */
    public UPSFiledPOA $pOA;
    public function definedProperties(): array
    {
        return ['pOA' => 'POA'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for POA.  Applicable for EEI form.
     *
     * @return UPSFiledPOA
     */
    public function getPOA(): UPSFiledPOA
    {
        return $this->pOA;
    }
    /**
     * Container for POA.  Applicable for EEI form.
     *
     * @param UPSFiledPOA $pOA
     *
     * @return self
     */
    public function setPOA(UPSFiledPOA $pOA): self
    {
        $this->pOA = $pOA;
        return $this;
    }
}