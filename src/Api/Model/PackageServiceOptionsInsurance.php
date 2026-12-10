<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PackageServiceOptionsInsurance implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container to hold Basic Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var InsuranceBasicFlexibleParcelIndicator
     */
    public InsuranceBasicFlexibleParcelIndicator $basicFlexibleParcelIndicator;
    /**
     * Container for Extended Flexible Parcel Indicator  Valid for UPS World Wide Express Freight shipments.
     *
     * @var InsuranceExtendedFlexibleParcelIndicator
     */
    public InsuranceExtendedFlexibleParcelIndicator $extendedFlexibleParcelIndicator;
    /**
     * Container to hold Time In Transit Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @var InsuranceTimeInTransitFlexibleParcelIndicator
     */
    public InsuranceTimeInTransitFlexibleParcelIndicator $timeInTransitFlexibleParcelIndicator;
    public function definedProperties(): array
    {
        return ['basicFlexibleParcelIndicator' => 'BasicFlexibleParcelIndicator', 'extendedFlexibleParcelIndicator' => 'ExtendedFlexibleParcelIndicator', 'timeInTransitFlexibleParcelIndicator' => 'TimeInTransitFlexibleParcelIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container to hold Basic Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return InsuranceBasicFlexibleParcelIndicator
     */
    public function getBasicFlexibleParcelIndicator(): InsuranceBasicFlexibleParcelIndicator
    {
        return $this->basicFlexibleParcelIndicator;
    }
    /**
     * Container to hold Basic Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @param InsuranceBasicFlexibleParcelIndicator $basicFlexibleParcelIndicator
     *
     * @return self
     */
    public function setBasicFlexibleParcelIndicator(InsuranceBasicFlexibleParcelIndicator $basicFlexibleParcelIndicator): self
    {
        $this->basicFlexibleParcelIndicator = $basicFlexibleParcelIndicator;
        return $this;
    }
    /**
     * Container for Extended Flexible Parcel Indicator  Valid for UPS World Wide Express Freight shipments.
     *
     * @return InsuranceExtendedFlexibleParcelIndicator
     */
    public function getExtendedFlexibleParcelIndicator(): InsuranceExtendedFlexibleParcelIndicator
    {
        return $this->extendedFlexibleParcelIndicator;
    }
    /**
     * Container for Extended Flexible Parcel Indicator  Valid for UPS World Wide Express Freight shipments.
     *
     * @param InsuranceExtendedFlexibleParcelIndicator $extendedFlexibleParcelIndicator
     *
     * @return self
     */
    public function setExtendedFlexibleParcelIndicator(InsuranceExtendedFlexibleParcelIndicator $extendedFlexibleParcelIndicator): self
    {
        $this->extendedFlexibleParcelIndicator = $extendedFlexibleParcelIndicator;
        return $this;
    }
    /**
     * Container to hold Time In Transit Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @return InsuranceTimeInTransitFlexibleParcelIndicator
     */
    public function getTimeInTransitFlexibleParcelIndicator(): InsuranceTimeInTransitFlexibleParcelIndicator
    {
        return $this->timeInTransitFlexibleParcelIndicator;
    }
    /**
     * Container to hold Time In Transit Flexible Parcel Indicator information.  Valid for UPS World Wide Express Freight shipments.
     *
     * @param InsuranceTimeInTransitFlexibleParcelIndicator $timeInTransitFlexibleParcelIndicator
     *
     * @return self
     */
    public function setTimeInTransitFlexibleParcelIndicator(InsuranceTimeInTransitFlexibleParcelIndicator $timeInTransitFlexibleParcelIndicator): self
    {
        $this->timeInTransitFlexibleParcelIndicator = $timeInTransitFlexibleParcelIndicator;
        return $this;
    }
}