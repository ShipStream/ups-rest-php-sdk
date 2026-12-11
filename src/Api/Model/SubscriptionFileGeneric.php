<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubscriptionFileGeneric implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Unique identifier that defines the type of activity.
     * - VM = Void for Manifest
     * - UR = Undeliverable Returns
     * - IR = Invoice Removal Successful
     * - TC = Transport Company USPS scan PS = 'Postal Service Possession Scan'
     * - FN = UPS Access Point/Alternate Delivery Location Email Notification Failure
     * - DS = Destination Scan
     * - AG = Package is in transit to a UPS facility
     * - RE = UPS Returns Exchange
     * - RP = Retail Pickup
     * - UD = Updated delivery date
     * - OD = Out for Delivery
     * - SD = Scheduled for Delivery
     * - FM = Tendered to FMP
     * - PT = UPS Courier Handoff (Package Tendered) DIALS -VX
     * - PC = UPS Courier Confirmation – XPLD -VX
     * 
     *
     * @var string
     */
    public string $activityType;
    /**
     * Package's tracking number.
     *
     * @var string
     */
    public string $trackingNumber;
    /**
     * Shipper's alphanumeric account number.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Container tag for shipment reference number.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<GenericShipmentReferenceNumber>
     */
    public array $shipmentReferenceNumber;
    /**
     * Package-level reference number.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<GenericPackageReferenceNumber>
     */
    public array $packageReferenceNumber;
    /**
     * Container for service code and description.
     *
     * @var GenericService
     */
    public GenericService $service;
    /**
     * Information about package activity.
     *
     * @var GenericActivity
     */
    public GenericActivity $activity;
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @var GenericBillToAccount
     */
    public GenericBillToAccount $billToAccount;
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @var GenericShipTo
     */
    public GenericShipTo $shipTo;
    /**
     * If Activity Type is "DS" or "UD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     * 
     * If Activity Type is "OD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     * 
     * If Activity Type is "SD", this element will contain agreed upon date with Customer for delivery Date. Format will be YYYYMMDD.
     * 
     *
     * @var string
     */
    public string $rescheduledDeliveryDate;
    /**
     * Failure notification information containing email address and Notification code
     *
     * @var GenericFailureNotification
     */
    public GenericFailureNotification $failureNotification;
    public function definedProperties(): array
    {
        return ['activityType' => 'ActivityType', 'trackingNumber' => 'TrackingNumber', 'shipperNumber' => 'ShipperNumber', 'shipmentReferenceNumber' => 'ShipmentReferenceNumber', 'packageReferenceNumber' => 'PackageReferenceNumber', 'service' => 'Service', 'activity' => 'Activity', 'billToAccount' => 'BillToAccount', 'shipTo' => 'ShipTo', 'rescheduledDeliveryDate' => 'RescheduledDeliveryDate', 'failureNotification' => 'FailureNotification'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Unique identifier that defines the type of activity.
     * - VM = Void for Manifest
     * - UR = Undeliverable Returns
     * - IR = Invoice Removal Successful
     * - TC = Transport Company USPS scan PS = 'Postal Service Possession Scan'
     * - FN = UPS Access Point/Alternate Delivery Location Email Notification Failure
     * - DS = Destination Scan
     * - AG = Package is in transit to a UPS facility
     * - RE = UPS Returns Exchange
     * - RP = Retail Pickup
     * - UD = Updated delivery date
     * - OD = Out for Delivery
     * - SD = Scheduled for Delivery
     * - FM = Tendered to FMP
     * - PT = UPS Courier Handoff (Package Tendered) DIALS -VX
     * - PC = UPS Courier Confirmation – XPLD -VX
     *
     * @return string
     */
    public function getActivityType(): string
    {
        return $this->activityType;
    }
    /**
     * Unique identifier that defines the type of activity.
     * - VM = Void for Manifest
     * - UR = Undeliverable Returns
     * - IR = Invoice Removal Successful
     * - TC = Transport Company USPS scan PS = 'Postal Service Possession Scan'
     * - FN = UPS Access Point/Alternate Delivery Location Email Notification Failure
     * - DS = Destination Scan
     * - AG = Package is in transit to a UPS facility
     * - RE = UPS Returns Exchange
     * - RP = Retail Pickup
     * - UD = Updated delivery date
     * - OD = Out for Delivery
     * - SD = Scheduled for Delivery
     * - FM = Tendered to FMP
     * - PT = UPS Courier Handoff (Package Tendered) DIALS -VX
     * - PC = UPS Courier Confirmation – XPLD -VX
     *
     * @param string $activityType
     *
     * @return self
     */
    public function setActivityType(string $activityType): self
    {
        $this->activityType = $activityType;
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
     * Shipper's alphanumeric account number.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Shipper's alphanumeric account number.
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
     * Container tag for shipment reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<GenericShipmentReferenceNumber>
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
     * @param list<GenericShipmentReferenceNumber> $shipmentReferenceNumber
     *
     * @return self
     */
    public function setShipmentReferenceNumber(array $shipmentReferenceNumber): self
    {
        $this->shipmentReferenceNumber = $shipmentReferenceNumber;
        return $this;
    }
    /**
     * Package-level reference number.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<GenericPackageReferenceNumber>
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
     * @param list<GenericPackageReferenceNumber> $packageReferenceNumber
     *
     * @return self
     */
    public function setPackageReferenceNumber(array $packageReferenceNumber): self
    {
        $this->packageReferenceNumber = $packageReferenceNumber;
        return $this;
    }
    /**
     * Container for service code and description.
     *
     * @return GenericService
     */
    public function getService(): GenericService
    {
        return $this->service;
    }
    /**
     * Container for service code and description.
     *
     * @param GenericService $service
     *
     * @return self
     */
    public function setService(GenericService $service): self
    {
        $this->service = $service;
        return $this;
    }
    /**
     * Information about package activity.
     *
     * @return GenericActivity
     */
    public function getActivity(): GenericActivity
    {
        return $this->activity;
    }
    /**
     * Information about package activity.
     *
     * @param GenericActivity $activity
     *
     * @return self
     */
    public function setActivity(GenericActivity $activity): self
    {
        $this->activity = $activity;
        return $this;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @return GenericBillToAccount
     */
    public function getBillToAccount(): GenericBillToAccount
    {
        return $this->billToAccount;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @param GenericBillToAccount $billToAccount
     *
     * @return self
     */
    public function setBillToAccount(GenericBillToAccount $billToAccount): self
    {
        $this->billToAccount = $billToAccount;
        return $this;
    }
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @return GenericShipTo
     */
    public function getShipTo(): GenericShipTo
    {
        return $this->shipTo;
    }
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @param GenericShipTo $shipTo
     *
     * @return self
     */
    public function setShipTo(GenericShipTo $shipTo): self
    {
        $this->shipTo = $shipTo;
        return $this;
    }
    /**
     * If Activity Type is "DS" or "UD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     *
     * If Activity Type is "OD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     *
     * If Activity Type is "SD", this element will contain agreed upon date with Customer for delivery Date. Format will be YYYYMMDD.
     *
     * @return string
     */
    public function getRescheduledDeliveryDate(): string
    {
        return $this->rescheduledDeliveryDate;
    }
    /**
     * If Activity Type is "DS" or "UD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     *
     * If Activity Type is "OD", this element will contain Rescheduled Delivery Date. Format will be YYYYMMDD.
     *
     * If Activity Type is "SD", this element will contain agreed upon date with Customer for delivery Date. Format will be YYYYMMDD.
     *
     * @param string $rescheduledDeliveryDate
     *
     * @return self
     */
    public function setRescheduledDeliveryDate(string $rescheduledDeliveryDate): self
    {
        $this->rescheduledDeliveryDate = $rescheduledDeliveryDate;
        return $this;
    }
    /**
     * Failure notification information containing email address and Notification code
     *
     * @return GenericFailureNotification
     */
    public function getFailureNotification(): GenericFailureNotification
    {
        return $this->failureNotification;
    }
    /**
     * Failure notification information containing email address and Notification code
     *
     * @param GenericFailureNotification $failureNotification
     *
     * @return self
     */
    public function setFailureNotification(GenericFailureNotification $failureNotification): self
    {
        $this->failureNotification = $failureNotification;
        return $this;
    }
}