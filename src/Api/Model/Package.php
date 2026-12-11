<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Package implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The container that has all the information related to the access point where the package is destined for/delivered to.
     *
     * @var AccessPointInformation
     */
    public AccessPointInformation $accessPointInformation;
    /**
     * @var list<Activity>
     */
    public array $activity;
    /**
     * The list of additional attributes that may be associated with the package. Presence of any element indicates the package has that attribute.
     *
     * @var list<string>
     */
    public array $additionalAttributes;
    /**
     * The list of additional services that may be associated with the package. Presence of any element indicates that the package has that service.
     *
     * @var list<string>
     */
    public array $additionalServices;
    /**
     * @var list<AlternateTrackingNumber>
     */
    public array $alternateTrackingNumber;
    /**
     * The container which has the current package status
     *
     * @var Status
     */
    public Status $currentStatus;
    /**
     * @var list<DeliveryDate>
     */
    public array $deliveryDate;
    /**
     * Container with all information related to the delivery of the package. Populated only when the package is delivered.
     *
     * @var DeliveryInformation
     */
    public DeliveryInformation $deliveryInformation;
    /**
     * The container which has all delivery times associated with the package.
     *
     * @var DeliveryTime
     */
    public DeliveryTime $deliveryTime;
    /**
     * milestones
     *
     * @var list<Milestones>
     */
    public array $milestones;
    /**
     * @var list<PackageAddress>
     */
    public array $packageAddress;
    /**
     * The total number of packages in the shipment. Note that this number may be greater than the number of returned packages in the response. In such cases subsequent calls are needed to get additional packages.
     *
     * @var int
     */
    public int $packageCount;
    /**
     * @var list<PaymentInformation>
     */
    public array $paymentInformation;
    /**
     * @var list<ReferenceNumber>
     */
    public array $referenceNumber;
    /**
     * The container which has the package service information.
     *
     * @var Service
     */
    public Service $service;
    /**
     * @var string
     */
    public string $statusCode;
    /**
     * The activity status description. Note: this field will be translated based on the locale provided in the request.
     *
     * @var string
     */
    public string $statusDescription;
    /**
     * Contains values which signify that certain data should be suppressed or hidden. Valid values: Tracking activity details should be hidden. Note: this is mainly intended for use by UPS.com applications.
     *
     * @var list<string>
     */
    public array $suppressionIndicators;
    /**
     * @var string
     */
    public string $trackingNumber;
    /**
     * The weight container for the package.
     *
     * @var Weight|null
     */
    public ?Weight $weight;
    public function definedProperties(): array
    {
        return ['accessPointInformation' => 'accessPointInformation', 'activity' => 'activity', 'additionalAttributes' => 'additionalAttributes', 'additionalServices' => 'additionalServices', 'alternateTrackingNumber' => 'alternateTrackingNumber', 'currentStatus' => 'currentStatus', 'deliveryDate' => 'deliveryDate', 'deliveryInformation' => 'deliveryInformation', 'deliveryTime' => 'deliveryTime', 'milestones' => 'milestones', 'packageAddress' => 'packageAddress', 'packageCount' => 'packageCount', 'paymentInformation' => 'paymentInformation', 'referenceNumber' => 'referenceNumber', 'service' => 'service', 'statusCode' => 'statusCode', 'statusDescription' => 'statusDescription', 'suppressionIndicators' => 'suppressionIndicators', 'trackingNumber' => 'trackingNumber', 'weight' => 'weight'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The container that has all the information related to the access point where the package is destined for/delivered to.
     *
     * @return AccessPointInformation
     */
    public function getAccessPointInformation(): AccessPointInformation
    {
        return $this->accessPointInformation;
    }
    /**
     * The container that has all the information related to the access point where the package is destined for/delivered to.
     *
     * @param AccessPointInformation $accessPointInformation
     *
     * @return self
     */
    public function setAccessPointInformation(AccessPointInformation $accessPointInformation): self
    {
        $this->accessPointInformation = $accessPointInformation;
        return $this;
    }
    /**
     * @return list<Activity>
     */
    public function getActivity(): array
    {
        return $this->activity;
    }
    /**
     * @param list<Activity> $activity
     *
     * @return self
     */
    public function setActivity(array $activity): self
    {
        $this->activity = $activity;
        return $this;
    }
    /**
     * The list of additional attributes that may be associated with the package. Presence of any element indicates the package has that attribute.
     *
     * @return list<string>
     */
    public function getAdditionalAttributes(): array
    {
        return $this->additionalAttributes;
    }
    /**
     * The list of additional attributes that may be associated with the package. Presence of any element indicates the package has that attribute.
     *
     * @param list<string> $additionalAttributes
     *
     * @return self
     */
    public function setAdditionalAttributes(array $additionalAttributes): self
    {
        $this->additionalAttributes = $additionalAttributes;
        return $this;
    }
    /**
     * The list of additional services that may be associated with the package. Presence of any element indicates that the package has that service.
     *
     * @return list<string>
     */
    public function getAdditionalServices(): array
    {
        return $this->additionalServices;
    }
    /**
     * The list of additional services that may be associated with the package. Presence of any element indicates that the package has that service.
     *
     * @param list<string> $additionalServices
     *
     * @return self
     */
    public function setAdditionalServices(array $additionalServices): self
    {
        $this->additionalServices = $additionalServices;
        return $this;
    }
    /**
     * @return list<AlternateTrackingNumber>
     */
    public function getAlternateTrackingNumber(): array
    {
        return $this->alternateTrackingNumber;
    }
    /**
     * @param list<AlternateTrackingNumber> $alternateTrackingNumber
     *
     * @return self
     */
    public function setAlternateTrackingNumber(array $alternateTrackingNumber): self
    {
        $this->alternateTrackingNumber = $alternateTrackingNumber;
        return $this;
    }
    /**
     * The container which has the current package status
     *
     * @return Status
     */
    public function getCurrentStatus(): Status
    {
        return $this->currentStatus;
    }
    /**
     * The container which has the current package status
     *
     * @param Status $currentStatus
     *
     * @return self
     */
    public function setCurrentStatus(Status $currentStatus): self
    {
        $this->currentStatus = $currentStatus;
        return $this;
    }
    /**
     * @return list<DeliveryDate>
     */
    public function getDeliveryDate(): array
    {
        return $this->deliveryDate;
    }
    /**
     * @param list<DeliveryDate> $deliveryDate
     *
     * @return self
     */
    public function setDeliveryDate(array $deliveryDate): self
    {
        $this->deliveryDate = $deliveryDate;
        return $this;
    }
    /**
     * Container with all information related to the delivery of the package. Populated only when the package is delivered.
     *
     * @return DeliveryInformation
     */
    public function getDeliveryInformation(): DeliveryInformation
    {
        return $this->deliveryInformation;
    }
    /**
     * Container with all information related to the delivery of the package. Populated only when the package is delivered.
     *
     * @param DeliveryInformation $deliveryInformation
     *
     * @return self
     */
    public function setDeliveryInformation(DeliveryInformation $deliveryInformation): self
    {
        $this->deliveryInformation = $deliveryInformation;
        return $this;
    }
    /**
     * The container which has all delivery times associated with the package.
     *
     * @return DeliveryTime
     */
    public function getDeliveryTime(): DeliveryTime
    {
        return $this->deliveryTime;
    }
    /**
     * The container which has all delivery times associated with the package.
     *
     * @param DeliveryTime $deliveryTime
     *
     * @return self
     */
    public function setDeliveryTime(DeliveryTime $deliveryTime): self
    {
        $this->deliveryTime = $deliveryTime;
        return $this;
    }
    /**
     * milestones
     *
     * @return list<Milestones>
     */
    public function getMilestones(): array
    {
        return $this->milestones;
    }
    /**
     * milestones
     *
     * @param list<Milestones> $milestones
     *
     * @return self
     */
    public function setMilestones(array $milestones): self
    {
        $this->milestones = $milestones;
        return $this;
    }
    /**
     * @return list<PackageAddress>
     */
    public function getPackageAddress(): array
    {
        return $this->packageAddress;
    }
    /**
     * @param list<PackageAddress> $packageAddress
     *
     * @return self
     */
    public function setPackageAddress(array $packageAddress): self
    {
        $this->packageAddress = $packageAddress;
        return $this;
    }
    /**
     * The total number of packages in the shipment. Note that this number may be greater than the number of returned packages in the response. In such cases subsequent calls are needed to get additional packages.
     *
     * @return int
     */
    public function getPackageCount(): int
    {
        return $this->packageCount;
    }
    /**
     * The total number of packages in the shipment. Note that this number may be greater than the number of returned packages in the response. In such cases subsequent calls are needed to get additional packages.
     *
     * @param int $packageCount
     *
     * @return self
     */
    public function setPackageCount(int $packageCount): self
    {
        $this->packageCount = $packageCount;
        return $this;
    }
    /**
     * @return list<PaymentInformation>
     */
    public function getPaymentInformation(): array
    {
        return $this->paymentInformation;
    }
    /**
     * @param list<PaymentInformation> $paymentInformation
     *
     * @return self
     */
    public function setPaymentInformation(array $paymentInformation): self
    {
        $this->paymentInformation = $paymentInformation;
        return $this;
    }
    /**
     * @return list<ReferenceNumber>
     */
    public function getReferenceNumber(): array
    {
        return $this->referenceNumber;
    }
    /**
     * @param list<ReferenceNumber> $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(array $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * The container which has the package service information.
     *
     * @return Service
     */
    public function getService(): Service
    {
        return $this->service;
    }
    /**
     * The container which has the package service information.
     *
     * @param Service $service
     *
     * @return self
     */
    public function setService(Service $service): self
    {
        $this->service = $service;
        return $this;
    }
    /**
     * @return string
     */
    public function getStatusCode(): string
    {
        return $this->statusCode;
    }
    /**
     * @param string $statusCode
     *
     * @return self
     */
    public function setStatusCode(string $statusCode): self
    {
        $this->statusCode = $statusCode;
        return $this;
    }
    /**
     * The activity status description. Note: this field will be translated based on the locale provided in the request.
     *
     * @return string
     */
    public function getStatusDescription(): string
    {
        return $this->statusDescription;
    }
    /**
     * The activity status description. Note: this field will be translated based on the locale provided in the request.
     *
     * @param string $statusDescription
     *
     * @return self
     */
    public function setStatusDescription(string $statusDescription): self
    {
        $this->statusDescription = $statusDescription;
        return $this;
    }
    /**
     * Contains values which signify that certain data should be suppressed or hidden. Valid values: Tracking activity details should be hidden. Note: this is mainly intended for use by UPS.com applications.
     *
     * @return list<string>
     */
    public function getSuppressionIndicators(): array
    {
        return $this->suppressionIndicators;
    }
    /**
     * Contains values which signify that certain data should be suppressed or hidden. Valid values: Tracking activity details should be hidden. Note: this is mainly intended for use by UPS.com applications.
     *
     * @param list<string> $suppressionIndicators
     *
     * @return self
     */
    public function setSuppressionIndicators(array $suppressionIndicators): self
    {
        $this->suppressionIndicators = $suppressionIndicators;
        return $this;
    }
    /**
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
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
     * The weight container for the package.
     *
     * @return Weight|null
     */
    public function getWeight(): ?Weight
    {
        return $this->weight ?? null;
    }
    /**
     * The weight container for the package.
     *
     * @param Weight|null $weight
     *
     * @return self
     */
    public function setWeight(?Weight $weight): self
    {
        $this->weight = $weight;
        return $this;
    }
}