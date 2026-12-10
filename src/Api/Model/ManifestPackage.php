<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ManifestPackage implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Information about package delivery activity.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<PackageActivity>
     */
    public array $activity;
    /**
     * Description of package merchandise.
     *
     * @var string
     */
    public string $description;
    /**
     * Container tag for package dimension information.
     * Length + 2 * (Width + Height) must be less than or equal to 130 IN or 330 CM.
     *
     * @var ManifestPackageDimensions
     */
    public ManifestPackageDimensions $dimensions;
    /**
     * Container tag for package dimensional weight.
     *
     * @var PackageDimensionalWeight
     */
    public PackageDimensionalWeight $dimensionalWeight;
    /**
     * Container tag for package weight. Required when the package type is not UPS Letter.
     *
     * @var ManifestPackagePackageWeight
     */
    public ManifestPackagePackageWeight $packageWeight;
    /**
     * Values for LargePackage are:
     * - 1 - Oversize 1
     * - 2 - Oversize 2
     * - 4 - Large package
     * 
     *
     * @var string
     */
    public string $largePackage;
    /**
     * Package's tracking number.
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Container tag for information about the package-level reference number.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<ManifestPackageReferenceNumber>
     */
    public array $referenceNumber;
    /**
     * Defines service options used for the package(s).
     *
     * @var ManifestPackagePackageServiceOptions
     */
    public ManifestPackagePackageServiceOptions $packageServiceOptions;
    /**
     * Presence of the tag indicates UPSPremiumCare applies to this package
     *
     * @var string
     */
    public string $uPSPremiumCareIndicator;
    public function definedProperties(): array
    {
        return ['activity' => 'Activity', 'description' => 'Description', 'dimensions' => 'Dimensions', 'dimensionalWeight' => 'DimensionalWeight', 'packageWeight' => 'PackageWeight', 'largePackage' => 'LargePackage', 'trackingNumber' => 'TrackingNumber', 'referenceNumber' => 'ReferenceNumber', 'packageServiceOptions' => 'PackageServiceOptions', 'uPSPremiumCareIndicator' => 'UPSPremiumCareIndicator'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Information about package delivery activity.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<PackageActivity>
     */
    public function getActivity(): array
    {
        return $this->activity;
    }
    /**
     * Information about package delivery activity.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<PackageActivity> $activity
     *
     * @return self
     */
    public function setActivity(array $activity): self
    {
        $this->activity = $activity;
        return $this;
    }
    /**
     * Description of package merchandise.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description of package merchandise.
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
    /**
     * Container tag for package dimension information.
     * Length + 2 * (Width + Height) must be less than or equal to 130 IN or 330 CM.
     *
     * @return ManifestPackageDimensions
     */
    public function getDimensions(): ManifestPackageDimensions
    {
        return $this->dimensions;
    }
    /**
     * Container tag for package dimension information.
     * Length + 2 * (Width + Height) must be less than or equal to 130 IN or 330 CM.
     *
     * @param ManifestPackageDimensions $dimensions
     *
     * @return self
     */
    public function setDimensions(ManifestPackageDimensions $dimensions): self
    {
        $this->dimensions = $dimensions;
        return $this;
    }
    /**
     * Container tag for package dimensional weight.
     *
     * @return PackageDimensionalWeight
     */
    public function getDimensionalWeight(): PackageDimensionalWeight
    {
        return $this->dimensionalWeight;
    }
    /**
     * Container tag for package dimensional weight.
     *
     * @param PackageDimensionalWeight $dimensionalWeight
     *
     * @return self
     */
    public function setDimensionalWeight(PackageDimensionalWeight $dimensionalWeight): self
    {
        $this->dimensionalWeight = $dimensionalWeight;
        return $this;
    }
    /**
     * Container tag for package weight. Required when the package type is not UPS Letter.
     *
     * @return ManifestPackagePackageWeight
     */
    public function getPackageWeight(): ManifestPackagePackageWeight
    {
        return $this->packageWeight;
    }
    /**
     * Container tag for package weight. Required when the package type is not UPS Letter.
     *
     * @param ManifestPackagePackageWeight $packageWeight
     *
     * @return self
     */
    public function setPackageWeight(ManifestPackagePackageWeight $packageWeight): self
    {
        $this->packageWeight = $packageWeight;
        return $this;
    }
    /**
     * Values for LargePackage are:
     * - 1 - Oversize 1
     * - 2 - Oversize 2
     * - 4 - Large package
     *
     * @return string
     */
    public function getLargePackage(): string
    {
        return $this->largePackage;
    }
    /**
     * Values for LargePackage are:
     * - 1 - Oversize 1
     * - 2 - Oversize 2
     * - 4 - Large package
     *
     * @param string $largePackage
     *
     * @return self
     */
    public function setLargePackage(string $largePackage): self
    {
        $this->largePackage = $largePackage;
        return $this;
    }
    /**
     * Package's tracking number.
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * Package's tracking number.
     *
     * @param string $trackingNumber
     *
     * @return self
     */
    public function setTrackingNumber(string $trackingNumber): self
    {
        $this->trackingNumber = $trackingNumber;
        return $this;
    }
    /**
     * Container tag for information about the package-level reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<ManifestPackageReferenceNumber>
     */
    public function getReferenceNumber(): array
    {
        return $this->referenceNumber;
    }
    /**
     * Container tag for information about the package-level reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<ManifestPackageReferenceNumber> $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(array $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * Defines service options used for the package(s).
     *
     * @return ManifestPackagePackageServiceOptions
     */
    public function getPackageServiceOptions(): ManifestPackagePackageServiceOptions
    {
        return $this->packageServiceOptions;
    }
    /**
     * Defines service options used for the package(s).
     *
     * @param ManifestPackagePackageServiceOptions $packageServiceOptions
     *
     * @return self
     */
    public function setPackageServiceOptions(ManifestPackagePackageServiceOptions $packageServiceOptions): self
    {
        $this->packageServiceOptions = $packageServiceOptions;
        return $this;
    }
    /**
     * Presence of the tag indicates UPSPremiumCare applies to this package
     *
     * @return string
     */
    public function getUPSPremiumCareIndicator(): string
    {
        return $this->uPSPremiumCareIndicator;
    }
    /**
     * Presence of the tag indicates UPSPremiumCare applies to this package
     *
     * @param string $uPSPremiumCareIndicator
     *
     * @return self
     */
    public function setUPSPremiumCareIndicator(string $uPSPremiumCareIndicator): self
    {
        $this->uPSPremiumCareIndicator = $uPSPremiumCareIndicator;
        return $this;
    }
}