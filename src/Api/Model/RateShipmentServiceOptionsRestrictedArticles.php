<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateShipmentServiceOptionsRestrictedArticles implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * This field is a flag to indicate if the package has Alcohol. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $alcoholicBeveragesIndicator;
    /**
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments. Lane check will happen based on postal code/ city.
     *
     * @var string
     */
    public string $diagnosticSpecimensIndicator;
    /**
     * This field is a flag to indicate if the package has Perishables. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $perishablesIndicator;
    /**
     * This field is a flag to indicate if the package has Plants. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $plantsIndicator;
    /**
     * This field is a flag to indicate if the package has Seeds. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $seedsIndicator;
    /**
     * This field is a flag to indicate if the package has Special Exceptions Restricted Materials. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $specialExceptionsIndicator;
    /**
     * This field is a flag to indicate if the package has Tobacco. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $tobaccoIndicator;
    /**
     * This field is a flag to indicate if the package has E-Cigarettes. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $eCigarettesIndicator;
    /**
     * This field is a flag to indicate if the package has Hemp/CBD. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var string
     */
    public string $hempCBDIndicator;
    public function definedProperties(): array
    {
        return ['alcoholicBeveragesIndicator' => 'AlcoholicBeveragesIndicator', 'diagnosticSpecimensIndicator' => 'DiagnosticSpecimensIndicator', 'perishablesIndicator' => 'PerishablesIndicator', 'plantsIndicator' => 'PlantsIndicator', 'seedsIndicator' => 'SeedsIndicator', 'specialExceptionsIndicator' => 'SpecialExceptionsIndicator', 'tobaccoIndicator' => 'TobaccoIndicator', 'eCigarettesIndicator' => 'ECigarettesIndicator', 'hempCBDIndicator' => 'HempCBDIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * This field is a flag to indicate if the package has Alcohol. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getAlcoholicBeveragesIndicator(): string
    {
        return $this->alcoholicBeveragesIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Alcohol. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments. Lane check will happen based on postal code/ city.
     *
     * @return string
     */
    public function getDiagnosticSpecimensIndicator(): string
    {
        return $this->diagnosticSpecimensIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Biological substances. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments. Lane check will happen based on postal code/ city.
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
     * This field is a flag to indicate if the package has Perishables. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getPerishablesIndicator(): string
    {
        return $this->perishablesIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Perishables. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
     * This field is a flag to indicate if the package has Plants. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getPlantsIndicator(): string
    {
        return $this->plantsIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Plants. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
     * This field is a flag to indicate if the package has Seeds. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getSeedsIndicator(): string
    {
        return $this->seedsIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Seeds. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
     * This field is a flag to indicate if the package has Special Exceptions Restricted Materials. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getSpecialExceptionsIndicator(): string
    {
        return $this->specialExceptionsIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Special Exceptions Restricted Materials. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
     * This field is a flag to indicate if the package has Tobacco. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getTobaccoIndicator(): string
    {
        return $this->tobaccoIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Tobacco. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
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
    /**
     * This field is a flag to indicate if the package has E-Cigarettes. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getECigarettesIndicator(): string
    {
        return $this->eCigarettesIndicator;
    }
    /**
     * This field is a flag to indicate if the package has E-Cigarettes. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @param string $eCigarettesIndicator
     *
     * @return self
     */
    public function setECigarettesIndicator(string $eCigarettesIndicator): self
    {
        $this->eCigarettesIndicator = $eCigarettesIndicator;
        return $this;
    }
    /**
     * This field is a flag to indicate if the package has Hemp/CBD. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return string
     */
    public function getHempCBDIndicator(): string
    {
        return $this->hempCBDIndicator;
    }
    /**
     * This field is a flag to indicate if the package has Hemp/CBD. True if present; false otherwise.  Valid for UPS World Wide Express Freight shipments.
     *
     * @param string $hempCBDIndicator
     *
     * @return self
     */
    public function setHempCBDIndicator(string $hempCBDIndicator): self
    {
        $this->hempCBDIndicator = $hempCBDIndicator;
        return $this;
    }
}