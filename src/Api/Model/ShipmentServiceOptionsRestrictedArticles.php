<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentServiceOptionsRestrictedArticles implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Shippers account needs to have a valid contract for Biological Substances. Lane check will happen based on postal code/ city.
     *
     * @var string
     */
    public string $diagnosticSpecimensIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Alcoholic Beverages  Shippers account needs to have a valid contract for Alcohol.
     *
     * @var string
     */
    public string $alcoholicBeveragesIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Perishable items.  Shippers account needs to have a valid contract for Perishables.
     *
     * @var string
     */
    public string $perishablesIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Plants  Shippers account needs to have a valid contract for Plants.
     *
     * @var string
     */
    public string $plantsIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Seeds.  Shippers account needs to have a valid contract for Seeds.
     *
     * @var string
     */
    public string $seedsIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Special Exception items.  Shippers account needs to have a valid contract for Special Exceptions.
     *
     * @var string
     */
    public string $specialExceptionsIndicator;
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Tobacco  Shippers account needs to have a valid contract for Tobacco.
     *
     * @var string
     */
    public string $tobaccoIndicator;
    public function definedProperties(): array
    {
        return ['diagnosticSpecimensIndicator' => 'DiagnosticSpecimensIndicator', 'alcoholicBeveragesIndicator' => 'AlcoholicBeveragesIndicator', 'perishablesIndicator' => 'PerishablesIndicator', 'plantsIndicator' => 'PlantsIndicator', 'seedsIndicator' => 'SeedsIndicator', 'specialExceptionsIndicator' => 'SpecialExceptionsIndicator', 'tobaccoIndicator' => 'TobaccoIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Shippers account needs to have a valid contract for Biological Substances. Lane check will happen based on postal code/ city.
     *
     * @return string
     */
    public function getDiagnosticSpecimensIndicator(): string
    {
        return $this->diagnosticSpecimensIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Shippers account needs to have a valid contract for Biological Substances. Lane check will happen based on postal code/ city.
     *
     * @param string $diagnosticSpecimensIndicator
     *
     * @return self
     */
    public function setDiagnosticSpecimensIndicator(string $diagnosticSpecimensIndicator): self
    {
        $this->diagnosticSpecimensIndicator = $diagnosticSpecimensIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Alcoholic Beverages  Shippers account needs to have a valid contract for Alcohol.
     *
     * @return string
     */
    public function getAlcoholicBeveragesIndicator(): string
    {
        return $this->alcoholicBeveragesIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Alcoholic Beverages  Shippers account needs to have a valid contract for Alcohol.
     *
     * @param string $alcoholicBeveragesIndicator
     *
     * @return self
     */
    public function setAlcoholicBeveragesIndicator(string $alcoholicBeveragesIndicator): self
    {
        $this->alcoholicBeveragesIndicator = $alcoholicBeveragesIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Perishable items.  Shippers account needs to have a valid contract for Perishables.
     *
     * @return string
     */
    public function getPerishablesIndicator(): string
    {
        return $this->perishablesIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Perishable items.  Shippers account needs to have a valid contract for Perishables.
     *
     * @param string $perishablesIndicator
     *
     * @return self
     */
    public function setPerishablesIndicator(string $perishablesIndicator): self
    {
        $this->perishablesIndicator = $perishablesIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Plants  Shippers account needs to have a valid contract for Plants.
     *
     * @return string
     */
    public function getPlantsIndicator(): string
    {
        return $this->plantsIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Plants  Shippers account needs to have a valid contract for Plants.
     *
     * @param string $plantsIndicator
     *
     * @return self
     */
    public function setPlantsIndicator(string $plantsIndicator): self
    {
        $this->plantsIndicator = $plantsIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Seeds.  Shippers account needs to have a valid contract for Seeds.
     *
     * @return string
     */
    public function getSeedsIndicator(): string
    {
        return $this->seedsIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Seeds.  Shippers account needs to have a valid contract for Seeds.
     *
     * @param string $seedsIndicator
     *
     * @return self
     */
    public function setSeedsIndicator(string $seedsIndicator): self
    {
        $this->seedsIndicator = $seedsIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Special Exception items.  Shippers account needs to have a valid contract for Special Exceptions.
     *
     * @return string
     */
    public function getSpecialExceptionsIndicator(): string
    {
        return $this->specialExceptionsIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Special Exception items.  Shippers account needs to have a valid contract for Special Exceptions.
     *
     * @param string $specialExceptionsIndicator
     *
     * @return self
     */
    public function setSpecialExceptionsIndicator(string $specialExceptionsIndicator): self
    {
        $this->specialExceptionsIndicator = $specialExceptionsIndicator;
        return $this;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Tobacco  Shippers account needs to have a valid contract for Tobacco.
     *
     * @return string
     */
    public function getTobaccoIndicator(): string
    {
        return $this->tobaccoIndicator;
    }
    /**
     * Presence/Absence Indicator. True if present; false otherwise. Any value is ignored. If present, indicates that the package contains Tobacco  Shippers account needs to have a valid contract for Tobacco.
     *
     * @param string $tobaccoIndicator
     *
     * @return self
     */
    public function setTobaccoIndicator(string $tobaccoIndicator): self
    {
        $this->tobaccoIndicator = $tobaccoIndicator;
        return $this;
    }
}