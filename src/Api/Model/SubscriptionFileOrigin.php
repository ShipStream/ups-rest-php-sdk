<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubscriptionFileOrigin implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Package-level reference number.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<OriginPackageReferenceNumber>
     */
    public array $packageReferenceNumber;
    /**
     * Container tag for shipment reference number.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<OriginShipmentReferenceNumber>
     */
    public array $shipmentReferenceNumber;
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Package's 1Z tracking number.
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Date that the package is picked up at the origin. Date format is YYYYMMDD.
     *
     * @var string
     */
    public string $date;
    /**
     * Time that the package is picked up at the origin. Time format is HHMMSS.
     *
     * @var string
     */
    public string $time;
    /**
     * Geographic location where an activity occurred during a movement of a package or shipment. (ActivityLocation in Origin is identical to the one in Manifest. But three of all elements in Origin/ActivityLocation/AddressArtifactFormat are populated in this release. Refer to Manifest for remaining unpopulated elements.)
     *
     * @var OriginActivityLocation
     */
    public OriginActivityLocation $activityLocation;
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @var OriginBillToAccount
     */
    public OriginBillToAccount $billToAccount;
    /**
     * Scheduled delivery date for destination address. Date format is YYYYMMDD.
     *
     * @var string
     */
    public string $scheduledDeliveryDate;
    /**
     * Scheduled delivery time for destination address. Time format is HHMMSS.
     *
     * @var string
     */
    public string $scheduledDeliveryTime;
    public function definedProperties(): array
    {
        return ['packageReferenceNumber' => 'PackageReferenceNumber', 'shipmentReferenceNumber' => 'ShipmentReferenceNumber', 'shipperNumber' => 'ShipperNumber', 'trackingNumber' => 'TrackingNumber', 'date' => 'Date', 'time' => 'Time', 'activityLocation' => 'ActivityLocation', 'billToAccount' => 'BillToAccount', 'scheduledDeliveryDate' => 'ScheduledDeliveryDate', 'scheduledDeliveryTime' => 'ScheduledDeliveryTime'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Package-level reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<OriginPackageReferenceNumber>
     */
    public function getPackageReferenceNumber(): array
    {
        return $this->packageReferenceNumber;
    }
    /**
     * Package-level reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<OriginPackageReferenceNumber> $packageReferenceNumber
     *
     * @return self
     */
    public function setPackageReferenceNumber(array $packageReferenceNumber): self
    {
        $this->packageReferenceNumber = $packageReferenceNumber;
        return $this;
    }
    /**
     * Container tag for shipment reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<OriginShipmentReferenceNumber>
     */
    public function getShipmentReferenceNumber(): array
    {
        return $this->shipmentReferenceNumber;
    }
    /**
     * Container tag for shipment reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<OriginShipmentReferenceNumber> $shipmentReferenceNumber
     *
     * @return self
     */
    public function setShipmentReferenceNumber(array $shipmentReferenceNumber): self
    {
        $this->shipmentReferenceNumber = $shipmentReferenceNumber;
        return $this;
    }
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Shipper's six digit alphanumeric account number.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
    /**
     * Package's 1Z tracking number.
     *
     * @return string
     */
    public function getTrackingNumber(): string
    {
        return $this->trackingNumber;
    }
    /**
     * Package's 1Z tracking number.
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
     * Date that the package is picked up at the origin. Date format is YYYYMMDD.
     *
     * @return string
     */
    public function getDate(): string
    {
        return $this->date;
    }
    /**
     * Date that the package is picked up at the origin. Date format is YYYYMMDD.
     *
     * @param string $date
     *
     * @return self
     */
    public function setDate(string $date): self
    {
        $this->date = $date;
        return $this;
    }
    /**
     * Time that the package is picked up at the origin. Time format is HHMMSS.
     *
     * @return string
     */
    public function getTime(): string
    {
        return $this->time;
    }
    /**
     * Time that the package is picked up at the origin. Time format is HHMMSS.
     *
     * @param string $time
     *
     * @return self
     */
    public function setTime(string $time): self
    {
        $this->time = $time;
        return $this;
    }
    /**
     * Geographic location where an activity occurred during a movement of a package or shipment. (ActivityLocation in Origin is identical to the one in Manifest. But three of all elements in Origin/ActivityLocation/AddressArtifactFormat are populated in this release. Refer to Manifest for remaining unpopulated elements.)
     *
     * @return OriginActivityLocation
     */
    public function getActivityLocation(): OriginActivityLocation
    {
        return $this->activityLocation;
    }
    /**
     * Geographic location where an activity occurred during a movement of a package or shipment. (ActivityLocation in Origin is identical to the one in Manifest. But three of all elements in Origin/ActivityLocation/AddressArtifactFormat are populated in this release. Refer to Manifest for remaining unpopulated elements.)
     *
     * @param OriginActivityLocation $activityLocation
     *
     * @return self
     */
    public function setActivityLocation(OriginActivityLocation $activityLocation): self
    {
        $this->activityLocation = $activityLocation;
        return $this;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @return OriginBillToAccount
     */
    public function getBillToAccount(): OriginBillToAccount
    {
        return $this->billToAccount;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @param OriginBillToAccount $billToAccount
     *
     * @return self
     */
    public function setBillToAccount(OriginBillToAccount $billToAccount): self
    {
        $this->billToAccount = $billToAccount;
        return $this;
    }
    /**
     * Scheduled delivery date for destination address. Date format is YYYYMMDD.
     *
     * @return string
     */
    public function getScheduledDeliveryDate(): string
    {
        return $this->scheduledDeliveryDate;
    }
    /**
     * Scheduled delivery date for destination address. Date format is YYYYMMDD.
     *
     * @param string $scheduledDeliveryDate
     *
     * @return self
     */
    public function setScheduledDeliveryDate(string $scheduledDeliveryDate): self
    {
        $this->scheduledDeliveryDate = $scheduledDeliveryDate;
        return $this;
    }
    /**
     * Scheduled delivery time for destination address. Time format is HHMMSS.
     *
     * @return string
     */
    public function getScheduledDeliveryTime(): string
    {
        return $this->scheduledDeliveryTime;
    }
    /**
     * Scheduled delivery time for destination address. Time format is HHMMSS.
     *
     * @param string $scheduledDeliveryTime
     *
     * @return self
     */
    public function setScheduledDeliveryTime(string $scheduledDeliveryTime): self
    {
        $this->scheduledDeliveryTime = $scheduledDeliveryTime;
        return $this;
    }
}