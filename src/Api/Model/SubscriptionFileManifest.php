<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class SubscriptionFileManifest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Shipper's record for a shipment.
     *
     * @var ManifestShipper
     */
    public ManifestShipper $shipper;
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @var ManifestShipTo
     */
    public ManifestShipTo $shipTo;
    /**
     * Shipment-level reference numbers.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<ManifestReferenceNumber>
     */
    public array $referenceNumber;
    /**
     * Container for service code and description.
     *
     * @var ManifestService
     */
    public ManifestService $service;
    /**
     * Should be set equal to the date on while the packages were picked up (may be prior days date if the transmission occurs after midnight). Formatted as YYYYMMDD.
     *
     * @var string
     */
    public string $pickupDate;
    /**
     * The date the shipment originally was scheduled for delivery. Formatted as YYYYMMDD.
     *
     * @var string
     */
    public string $scheduledDeliveryDate;
    /**
     * Schedule delivery time. Time format is HHMMSS
     *
     * @var string
     */
    public string $scheduledDeliveryTime;
    /**
     * If the tag is present then the shipment is a document, otherwise the shipment is a non-document. Valid values:
     * - 1 = Letter
     * - 2 = Document (Non-Letter Document)
     * - 3 = Non-Document
     * - 4 = Pallet
     * 
     *
     * @var string
     */
    public string $documentsOnly;
    /**
     * Defines a package.
     * 
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     * 
     *
     * @var list<ManifestPackage>
     */
    public array $package;
    /**
     * Container tag for optional UPS services related to a shipment.
     *
     * @var ManifestShipmentServiceOptions
     */
    public ManifestShipmentServiceOptions $shipmentServiceOptions;
    /**
     * Country or Territory  of Manufacture of the contents of the package.
     *
     * @var string
     */
    public string $manufactureCountry;
    /**
     * Harmonized code of the package.
     *
     * @var string
     */
    public string $harmonizedCode;
    /**
     * Information about shipment's customs value.
     *
     * @var ManifestCustomsValue
     */
    public ManifestCustomsValue $customsValue;
    /**
     * User-defined special instructions for delivery.
     *
     * @var string
     */
    public string $specialInstructions;
    /**
     * Shipment charge type.
     * Valid values:
     * C/F - Cost and Freight
     * C/B - Consignee Billed Package
     * F/C - Freight Collect
     * DDP - Delivered Duty Paid
     * VAT Unpaid
     * FOB - Free On Board
     * P/P - Prepaid
     * F/D - Free Domicile
     * T/P - Third Party Billing
     *
     * @var string
     */
    public string $shipmentChargeType;
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @var ManifestBillToAccount
     */
    public ManifestBillToAccount $billToAccount;
    /**
     * Indicates if consignee will be billed the shipment.
     *
     * @var string
     */
    public string $consigneeBillIndicator;
    /**
     * Indicates whether or not to collect bill at time of delivery.
     *
     * @var string
     */
    public string $collectBillIndicator;
    /**
     * Indicates Location Assured Values: Y - Location Assured accessorial requested
     *
     * @var string
     */
    public string $locationAssured;
    /**
     * Import Control Indication is used to designate that the shipment is an Import Control shipment. If the shipment is an import control shipment then this element will have value. For no import shipment this will not be appear
     *
     * @var string
     */
    public string $importControl;
    /**
     * Indicates Label Delivery Method, Values are: LDE Electronic Label. LDO One Attempt. LDP Print Label. LDT Three Attempt. LPM Print and Mail Label.
     *
     * @var string
     */
    public string $labelDeliveryMethod;
    /**
     * Commercial Invoice Removal (CIR) is an accessorial or indication that will allow a shipper to dictate that UPS remove the Commercial Invoice from the user's shipment before the shipment is delivered to the ultimate consignee. If shipment is CIR then this element will have value. For no CIR this element will not be appear
     *
     * @var string
     */
    public string $commercialInvoiceRemoval;
    /**
     * Postal Service Tracking ID transport company tracking number.
     *
     * @var string
     */
    public string $postalServiceTrackingID;
    /**
     * (RFA) UPS returns flexible access. This element will appear with value only when returns flexible access uploaded. For no returns flexible access this element will not be appear
     *
     * @var string
     */
    public string $returnsFlexibleAccess;
    /**
     * UPS carbon neutral is a term used to reflect a generic term for the tagging to be included on any document, label, e-mail, etc. used to identify that the UPS carbon neutral fee is applied. This element will appear only when shipment is UPS carbon neutral with value. For non UPS carbon neutral shipping this element appear.
     *
     * @var string
     */
    public string $uPScarbonneutral;
    /**
     * This element will have value "PAC" for CAR shipments. For no CAR shipments this element will not be appeared.
     *
     * @var string
     */
    public string $product;
    /**
     * UPS Return and Exchange – This element will appear with value Y only when UPS Return and Exchange was requested. For no UPS Returns and Exchange then this element will not appear
     *
     * @var string
     */
    public string $uPSReturnsExchange;
    /**
     * Lift Gate On Delivery - This element will appear only when Lift Gate For Delivery was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for Delivery was requested, this element will not appear.
     *
     * @var string
     */
    public string $liftGateOnDelivery;
    /**
     * Lift Gate On PickUp - This element will appear only when Lift Gate For PickUp was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for PickUp was requested, this element will not appear.
     *
     * @var string
     */
    public string $liftGateOnPickUp;
    /**
     * Pickup Preference -This element will appear only when Dropoff At UPS Facility was requested for UPS World Wide Express Freight Shipments. If no Dropoff At UPS Facility was requested, this element will not appear.
     *
     * @var string
     */
    public string $pickupPreference;
    /**
     * Delivery Preference - This element will appear only when Hold for pick up was requested for UPS World Wide Express Freight Shipments. If no Hold for pick up was requested, this element will not appear.
     *
     * @var string
     */
    public string $deliveryPreference;
    /**
     * "Y" Indicates Shipment is Direct to Retail.
     *
     * @var string
     */
    public string $holdForPickupAtUPSAccessPoint;
    /**
     * Information about Hold for Pickup UPS Access Point Address
     *
     * @var ManifestUAPAddress
     */
    public ManifestUAPAddress $uAPAddress;
    /**
     * "Y" Indicates Shipment is Deliver to Addressee.
     *
     * @var string
     */
    public string $deliverToAddresseeOnlyIndicator;
    /**
     * "Y" Indicates Shipment is Cash on Delivery in Direct to Retail
     *
     * @var string
     */
    public string $uPSAccessPointCODIndicator;
    /**
     * An accessorial Indicator flag: Y = Clinical Trial accessorial provided in Manifest. Spaces = Clinical Trial accessorial not provided in Manifest.
     *
     * @var string
     */
    public string $clinicalTrialIndicator;
    /**
     * An unique Clinical Trial associated with the shipment provided in Manifest.
     *
     * @var string
     */
    public string $clinicalTrialIndicationNumber;
    /**
     * An accessorial Indicator flag: Y = Category A Hazardous materials accessorial provided in Manifest. Spaces = Category A Hazardous materials accessorial not provided in Manifest.
     *
     * @var string
     */
    public string $categoryAHazardousIndicator;
    /**
     * An accessorial Indicator flag: Y = Direct Delivery accessorisal provided in Manifest. Spaces = Direct Delivery accessorial not provided in Manifest.
     *
     * @var string
     */
    public string $directDeliveryIndicator;
    /**
     * "Y" indicates Shipment has PackageReleaseCode Accessorial.
     *
     * @var string
     */
    public string $packageReleaseCodeIndicator;
    /**
     * "Y" indicates that a UPS Proactive Response Accessorial is provided.
     *
     * @var string
     */
    public string $proactiveResponseIndicator;
    /**
     * "Y" indicates that a Heavy Goods White Glove Delivery Accessorial is provided.
     *
     * @var string
     */
    public string $whiteGloveDeliveryIndicator;
    /**
     * "Y" indicates that a Heavy Goods Room of Choice Accessorial is provided.
     *
     * @var string
     */
    public string $roomOfChoiceIndicator;
    /**
     * "Y" indicates that a Heavy Goods Installation Delivery Accessorial is provided.
     *
     * @var string
     */
    public string $installationDeliveryIndicator;
    /**
     * "Y" indicates that a Heavy Goods Item Disposal Accessorial is provided.
     *
     * @var string
     */
    public string $itemDisposalIndicator;
    /**
     * Lead Tracking Number in shipment
     *
     * @var string
     */
    public string $leadShipmentTrackingNumber;
    /**
     * "Y"  indicates that a SaturdayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @var string
     */
    public string $saturdayNonPremiumCommercialDeliveryIndicator;
    /**
     * "Y"  indicates that a SundayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @var string
     */
    public string $sundayNonPremiumCommercialDeliveryIndicator;
    /**
     * "Y" indicates that the UPS Premier accessorial is provided.
     *
     * @var string
     */
    public string $uPSPremierAccessorialIndicator;
    /**
     * Indicates the UPS Premier category applied to the package Valid values:
     * - 'PRS' – UPS Premier Silver
     * - 'PRG' – UPS Premier Gold
     * - 'PRP' - UPS Premier Platinum
     * 
     *
     * @var string
     */
    public string $uPSPremierCategoryCode;
    public function definedProperties(): array
    {
        return ['shipper' => 'Shipper', 'shipTo' => 'ShipTo', 'referenceNumber' => 'ReferenceNumber', 'service' => 'Service', 'pickupDate' => 'PickupDate', 'scheduledDeliveryDate' => 'ScheduledDeliveryDate', 'scheduledDeliveryTime' => 'ScheduledDeliveryTime', 'documentsOnly' => 'DocumentsOnly', 'package' => 'Package', 'shipmentServiceOptions' => 'ShipmentServiceOptions', 'manufactureCountry' => 'ManufactureCountry', 'harmonizedCode' => 'HarmonizedCode', 'customsValue' => 'CustomsValue', 'specialInstructions' => 'SpecialInstructions', 'shipmentChargeType' => 'ShipmentChargeType', 'billToAccount' => 'BillToAccount', 'consigneeBillIndicator' => 'ConsigneeBillIndicator', 'collectBillIndicator' => 'CollectBillIndicator', 'locationAssured' => 'LocationAssured', 'importControl' => 'ImportControl', 'labelDeliveryMethod' => 'LabelDeliveryMethod', 'commercialInvoiceRemoval' => 'CommercialInvoiceRemoval', 'postalServiceTrackingID' => 'PostalServiceTrackingID', 'returnsFlexibleAccess' => 'ReturnsFlexibleAccess', 'uPScarbonneutral' => 'UPScarbonneutral', 'product' => 'Product', 'uPSReturnsExchange' => 'UPSReturnsExchange', 'liftGateOnDelivery' => 'LiftGateOnDelivery', 'liftGateOnPickUp' => 'LiftGateOnPickUp', 'pickupPreference' => 'PickupPreference', 'deliveryPreference' => 'DeliveryPreference', 'holdForPickupAtUPSAccessPoint' => 'HoldForPickupAtUPSAccessPoint', 'uAPAddress' => 'UAPAddress', 'deliverToAddresseeOnlyIndicator' => 'DeliverToAddresseeOnlyIndicator', 'uPSAccessPointCODIndicator' => 'UPSAccessPointCODIndicator', 'clinicalTrialIndicator' => 'ClinicalTrialIndicator', 'clinicalTrialIndicationNumber' => 'ClinicalTrialIndicationNumber', 'categoryAHazardousIndicator' => 'CategoryAHazardousIndicator', 'directDeliveryIndicator' => 'DirectDeliveryIndicator', 'packageReleaseCodeIndicator' => 'PackageReleaseCodeIndicator', 'proactiveResponseIndicator' => 'ProactiveResponseIndicator', 'whiteGloveDeliveryIndicator' => 'WhiteGloveDeliveryIndicator', 'roomOfChoiceIndicator' => 'RoomOfChoiceIndicator', 'installationDeliveryIndicator' => 'InstallationDeliveryIndicator', 'itemDisposalIndicator' => 'ItemDisposalIndicator', 'leadShipmentTrackingNumber' => 'LeadShipmentTrackingNumber', 'saturdayNonPremiumCommercialDeliveryIndicator' => 'SaturdayNonPremiumCommercialDeliveryIndicator', 'sundayNonPremiumCommercialDeliveryIndicator' => 'SundayNonPremiumCommercialDeliveryIndicator', 'uPSPremierAccessorialIndicator' => 'UPSPremierAccessorialIndicator', 'uPSPremierCategoryCode' => 'UPSPremierCategoryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Shipper's record for a shipment.
     *
     * @return ManifestShipper
     */
    public function getShipper(): ManifestShipper
    {
        return $this->shipper;
    }
    /**
     * Shipper's record for a shipment.
     *
     * @param ManifestShipper $shipper
     *
     * @return self
     */
    public function setShipper(ManifestShipper $shipper): self
    {
        $this->shipper = $shipper;
        return $this;
    }
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @return ManifestShipTo
     */
    public function getShipTo(): ManifestShipTo
    {
        return $this->shipTo;
    }
    /**
     * Address and contact information describing the location where a return is to be delivered.
     *
     * @param ManifestShipTo $shipTo
     *
     * @return self
     */
    public function setShipTo(ManifestShipTo $shipTo): self
    {
        $this->shipTo = $shipTo;
        return $this;
    }
    /**
     * Shipment-level reference numbers.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<ManifestReferenceNumber>
     */
    public function getReferenceNumber(): array
    {
        return $this->referenceNumber;
    }
    /**
     * Shipment-level reference numbers.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<ManifestReferenceNumber> $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(array $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * Container for service code and description.
     *
     * @return ManifestService
     */
    public function getService(): ManifestService
    {
        return $this->service;
    }
    /**
     * Container for service code and description.
     *
     * @param ManifestService $service
     *
     * @return self
     */
    public function setService(ManifestService $service): self
    {
        $this->service = $service;
        return $this;
    }
    /**
     * Should be set equal to the date on while the packages were picked up (may be prior days date if the transmission occurs after midnight). Formatted as YYYYMMDD.
     *
     * @return string
     */
    public function getPickupDate(): string
    {
        return $this->pickupDate;
    }
    /**
     * Should be set equal to the date on while the packages were picked up (may be prior days date if the transmission occurs after midnight). Formatted as YYYYMMDD.
     *
     * @param string $pickupDate
     *
     * @return self
     */
    public function setPickupDate(string $pickupDate): self
    {
        $this->pickupDate = $pickupDate;
        return $this;
    }
    /**
     * The date the shipment originally was scheduled for delivery. Formatted as YYYYMMDD.
     *
     * @return string
     */
    public function getScheduledDeliveryDate(): string
    {
        return $this->scheduledDeliveryDate;
    }
    /**
     * The date the shipment originally was scheduled for delivery. Formatted as YYYYMMDD.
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
     * Schedule delivery time. Time format is HHMMSS
     *
     * @return string
     */
    public function getScheduledDeliveryTime(): string
    {
        return $this->scheduledDeliveryTime;
    }
    /**
     * Schedule delivery time. Time format is HHMMSS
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
    /**
     * If the tag is present then the shipment is a document, otherwise the shipment is a non-document. Valid values:
     * - 1 = Letter
     * - 2 = Document (Non-Letter Document)
     * - 3 = Non-Document
     * - 4 = Pallet
     *
     * @return string
     */
    public function getDocumentsOnly(): string
    {
        return $this->documentsOnly;
    }
    /**
     * If the tag is present then the shipment is a document, otherwise the shipment is a non-document. Valid values:
     * - 1 = Letter
     * - 2 = Document (Non-Letter Document)
     * - 3 = Non-Document
     * - 4 = Pallet
     *
     * @param string $documentsOnly
     *
     * @return self
     */
    public function setDocumentsOnly(string $documentsOnly): self
    {
        $this->documentsOnly = $documentsOnly;
        return $this;
    }
    /**
     * Defines a package.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @return list<ManifestPackage>
     */
    public function getPackage(): array
    {
        return $this->package;
    }
    /**
     * Defines a package.
     *
     * **NOTE:** For versions >= v2, this element will always be returned as an array. For requests using version = v1, this element will be returned as an array if there is more than one object and a single object if there is only 1.
     *
     * @param list<ManifestPackage> $package
     *
     * @return self
     */
    public function setPackage(array $package): self
    {
        $this->package = $package;
        return $this;
    }
    /**
     * Container tag for optional UPS services related to a shipment.
     *
     * @return ManifestShipmentServiceOptions
     */
    public function getShipmentServiceOptions(): ManifestShipmentServiceOptions
    {
        return $this->shipmentServiceOptions;
    }
    /**
     * Container tag for optional UPS services related to a shipment.
     *
     * @param ManifestShipmentServiceOptions $shipmentServiceOptions
     *
     * @return self
     */
    public function setShipmentServiceOptions(ManifestShipmentServiceOptions $shipmentServiceOptions): self
    {
        $this->shipmentServiceOptions = $shipmentServiceOptions;
        return $this;
    }
    /**
     * Country or Territory  of Manufacture of the contents of the package.
     *
     * @return string
     */
    public function getManufactureCountry(): string
    {
        return $this->manufactureCountry;
    }
    /**
     * Country or Territory  of Manufacture of the contents of the package.
     *
     * @param string $manufactureCountry
     *
     * @return self
     */
    public function setManufactureCountry(string $manufactureCountry): self
    {
        $this->manufactureCountry = $manufactureCountry;
        return $this;
    }
    /**
     * Harmonized code of the package.
     *
     * @return string
     */
    public function getHarmonizedCode(): string
    {
        return $this->harmonizedCode;
    }
    /**
     * Harmonized code of the package.
     *
     * @param string $harmonizedCode
     *
     * @return self
     */
    public function setHarmonizedCode(string $harmonizedCode): self
    {
        $this->harmonizedCode = $harmonizedCode;
        return $this;
    }
    /**
     * Information about shipment's customs value.
     *
     * @return ManifestCustomsValue
     */
    public function getCustomsValue(): ManifestCustomsValue
    {
        return $this->customsValue;
    }
    /**
     * Information about shipment's customs value.
     *
     * @param ManifestCustomsValue $customsValue
     *
     * @return self
     */
    public function setCustomsValue(ManifestCustomsValue $customsValue): self
    {
        $this->customsValue = $customsValue;
        return $this;
    }
    /**
     * User-defined special instructions for delivery.
     *
     * @return string
     */
    public function getSpecialInstructions(): string
    {
        return $this->specialInstructions;
    }
    /**
     * User-defined special instructions for delivery.
     *
     * @param string $specialInstructions
     *
     * @return self
     */
    public function setSpecialInstructions(string $specialInstructions): self
    {
        $this->specialInstructions = $specialInstructions;
        return $this;
    }
    /**
     * Shipment charge type.
     * Valid values:
     * C/F - Cost and Freight
     * C/B - Consignee Billed Package
     * F/C - Freight Collect
     * DDP - Delivered Duty Paid
     * VAT Unpaid
     * FOB - Free On Board
     * P/P - Prepaid
     * F/D - Free Domicile
     * T/P - Third Party Billing
     *
     * @return string
     */
    public function getShipmentChargeType(): string
    {
        return $this->shipmentChargeType;
    }
    /**
     * Shipment charge type.
     * Valid values:
     * C/F - Cost and Freight
     * C/B - Consignee Billed Package
     * F/C - Freight Collect
     * DDP - Delivered Duty Paid
     * VAT Unpaid
     * FOB - Free On Board
     * P/P - Prepaid
     * F/D - Free Domicile
     * T/P - Third Party Billing
     *
     * @param string $shipmentChargeType
     *
     * @return self
     */
    public function setShipmentChargeType(string $shipmentChargeType): self
    {
        $this->shipmentChargeType = $shipmentChargeType;
        return $this;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @return ManifestBillToAccount
     */
    public function getBillToAccount(): ManifestBillToAccount
    {
        return $this->billToAccount;
    }
    /**
     * The information provided within this container identifies the shipper number and billing option the user specified to view during the subscription process.
     *
     * @param ManifestBillToAccount $billToAccount
     *
     * @return self
     */
    public function setBillToAccount(ManifestBillToAccount $billToAccount): self
    {
        $this->billToAccount = $billToAccount;
        return $this;
    }
    /**
     * Indicates if consignee will be billed the shipment.
     *
     * @return string
     */
    public function getConsigneeBillIndicator(): string
    {
        return $this->consigneeBillIndicator;
    }
    /**
     * Indicates if consignee will be billed the shipment.
     *
     * @param string $consigneeBillIndicator
     *
     * @return self
     */
    public function setConsigneeBillIndicator(string $consigneeBillIndicator): self
    {
        $this->consigneeBillIndicator = $consigneeBillIndicator;
        return $this;
    }
    /**
     * Indicates whether or not to collect bill at time of delivery.
     *
     * @return string
     */
    public function getCollectBillIndicator(): string
    {
        return $this->collectBillIndicator;
    }
    /**
     * Indicates whether or not to collect bill at time of delivery.
     *
     * @param string $collectBillIndicator
     *
     * @return self
     */
    public function setCollectBillIndicator(string $collectBillIndicator): self
    {
        $this->collectBillIndicator = $collectBillIndicator;
        return $this;
    }
    /**
     * Indicates Location Assured Values: Y - Location Assured accessorial requested
     *
     * @return string
     */
    public function getLocationAssured(): string
    {
        return $this->locationAssured;
    }
    /**
     * Indicates Location Assured Values: Y - Location Assured accessorial requested
     *
     * @param string $locationAssured
     *
     * @return self
     */
    public function setLocationAssured(string $locationAssured): self
    {
        $this->locationAssured = $locationAssured;
        return $this;
    }
    /**
     * Import Control Indication is used to designate that the shipment is an Import Control shipment. If the shipment is an import control shipment then this element will have value. For no import shipment this will not be appear
     *
     * @return string
     */
    public function getImportControl(): string
    {
        return $this->importControl;
    }
    /**
     * Import Control Indication is used to designate that the shipment is an Import Control shipment. If the shipment is an import control shipment then this element will have value. For no import shipment this will not be appear
     *
     * @param string $importControl
     *
     * @return self
     */
    public function setImportControl(string $importControl): self
    {
        $this->importControl = $importControl;
        return $this;
    }
    /**
     * Indicates Label Delivery Method, Values are: LDE Electronic Label. LDO One Attempt. LDP Print Label. LDT Three Attempt. LPM Print and Mail Label.
     *
     * @return string
     */
    public function getLabelDeliveryMethod(): string
    {
        return $this->labelDeliveryMethod;
    }
    /**
     * Indicates Label Delivery Method, Values are: LDE Electronic Label. LDO One Attempt. LDP Print Label. LDT Three Attempt. LPM Print and Mail Label.
     *
     * @param string $labelDeliveryMethod
     *
     * @return self
     */
    public function setLabelDeliveryMethod(string $labelDeliveryMethod): self
    {
        $this->labelDeliveryMethod = $labelDeliveryMethod;
        return $this;
    }
    /**
     * Commercial Invoice Removal (CIR) is an accessorial or indication that will allow a shipper to dictate that UPS remove the Commercial Invoice from the user's shipment before the shipment is delivered to the ultimate consignee. If shipment is CIR then this element will have value. For no CIR this element will not be appear
     *
     * @return string
     */
    public function getCommercialInvoiceRemoval(): string
    {
        return $this->commercialInvoiceRemoval;
    }
    /**
     * Commercial Invoice Removal (CIR) is an accessorial or indication that will allow a shipper to dictate that UPS remove the Commercial Invoice from the user's shipment before the shipment is delivered to the ultimate consignee. If shipment is CIR then this element will have value. For no CIR this element will not be appear
     *
     * @param string $commercialInvoiceRemoval
     *
     * @return self
     */
    public function setCommercialInvoiceRemoval(string $commercialInvoiceRemoval): self
    {
        $this->commercialInvoiceRemoval = $commercialInvoiceRemoval;
        return $this;
    }
    /**
     * Postal Service Tracking ID transport company tracking number.
     *
     * @return string
     */
    public function getPostalServiceTrackingID(): string
    {
        return $this->postalServiceTrackingID;
    }
    /**
     * Postal Service Tracking ID transport company tracking number.
     *
     * @param string $postalServiceTrackingID
     *
     * @return self
     */
    public function setPostalServiceTrackingID(string $postalServiceTrackingID): self
    {
        $this->postalServiceTrackingID = $postalServiceTrackingID;
        return $this;
    }
    /**
     * (RFA) UPS returns flexible access. This element will appear with value only when returns flexible access uploaded. For no returns flexible access this element will not be appear
     *
     * @return string
     */
    public function getReturnsFlexibleAccess(): string
    {
        return $this->returnsFlexibleAccess;
    }
    /**
     * (RFA) UPS returns flexible access. This element will appear with value only when returns flexible access uploaded. For no returns flexible access this element will not be appear
     *
     * @param string $returnsFlexibleAccess
     *
     * @return self
     */
    public function setReturnsFlexibleAccess(string $returnsFlexibleAccess): self
    {
        $this->returnsFlexibleAccess = $returnsFlexibleAccess;
        return $this;
    }
    /**
     * UPS carbon neutral is a term used to reflect a generic term for the tagging to be included on any document, label, e-mail, etc. used to identify that the UPS carbon neutral fee is applied. This element will appear only when shipment is UPS carbon neutral with value. For non UPS carbon neutral shipping this element appear.
     *
     * @return string
     */
    public function getUPScarbonneutral(): string
    {
        return $this->uPScarbonneutral;
    }
    /**
     * UPS carbon neutral is a term used to reflect a generic term for the tagging to be included on any document, label, e-mail, etc. used to identify that the UPS carbon neutral fee is applied. This element will appear only when shipment is UPS carbon neutral with value. For non UPS carbon neutral shipping this element appear.
     *
     * @param string $uPScarbonneutral
     *
     * @return self
     */
    public function setUPScarbonneutral(string $uPScarbonneutral): self
    {
        $this->uPScarbonneutral = $uPScarbonneutral;
        return $this;
    }
    /**
     * This element will have value "PAC" for CAR shipments. For no CAR shipments this element will not be appeared.
     *
     * @return string
     */
    public function getProduct(): string
    {
        return $this->product;
    }
    /**
     * This element will have value "PAC" for CAR shipments. For no CAR shipments this element will not be appeared.
     *
     * @param string $product
     *
     * @return self
     */
    public function setProduct(string $product): self
    {
        $this->product = $product;
        return $this;
    }
    /**
     * UPS Return and Exchange – This element will appear with value Y only when UPS Return and Exchange was requested. For no UPS Returns and Exchange then this element will not appear
     *
     * @return string
     */
    public function getUPSReturnsExchange(): string
    {
        return $this->uPSReturnsExchange;
    }
    /**
     * UPS Return and Exchange – This element will appear with value Y only when UPS Return and Exchange was requested. For no UPS Returns and Exchange then this element will not appear
     *
     * @param string $uPSReturnsExchange
     *
     * @return self
     */
    public function setUPSReturnsExchange(string $uPSReturnsExchange): self
    {
        $this->uPSReturnsExchange = $uPSReturnsExchange;
        return $this;
    }
    /**
     * Lift Gate On Delivery - This element will appear only when Lift Gate For Delivery was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for Delivery was requested, this element will not appear.
     *
     * @return string
     */
    public function getLiftGateOnDelivery(): string
    {
        return $this->liftGateOnDelivery;
    }
    /**
     * Lift Gate On Delivery - This element will appear only when Lift Gate For Delivery was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for Delivery was requested, this element will not appear.
     *
     * @param string $liftGateOnDelivery
     *
     * @return self
     */
    public function setLiftGateOnDelivery(string $liftGateOnDelivery): self
    {
        $this->liftGateOnDelivery = $liftGateOnDelivery;
        return $this;
    }
    /**
     * Lift Gate On PickUp - This element will appear only when Lift Gate For PickUp was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for PickUp was requested, this element will not appear.
     *
     * @return string
     */
    public function getLiftGateOnPickUp(): string
    {
        return $this->liftGateOnPickUp;
    }
    /**
     * Lift Gate On PickUp - This element will appear only when Lift Gate For PickUp was requested for UPS World Wide Express Freight Shipments. If no Lift Gate for PickUp was requested, this element will not appear.
     *
     * @param string $liftGateOnPickUp
     *
     * @return self
     */
    public function setLiftGateOnPickUp(string $liftGateOnPickUp): self
    {
        $this->liftGateOnPickUp = $liftGateOnPickUp;
        return $this;
    }
    /**
     * Pickup Preference -This element will appear only when Dropoff At UPS Facility was requested for UPS World Wide Express Freight Shipments. If no Dropoff At UPS Facility was requested, this element will not appear.
     *
     * @return string
     */
    public function getPickupPreference(): string
    {
        return $this->pickupPreference;
    }
    /**
     * Pickup Preference -This element will appear only when Dropoff At UPS Facility was requested for UPS World Wide Express Freight Shipments. If no Dropoff At UPS Facility was requested, this element will not appear.
     *
     * @param string $pickupPreference
     *
     * @return self
     */
    public function setPickupPreference(string $pickupPreference): self
    {
        $this->pickupPreference = $pickupPreference;
        return $this;
    }
    /**
     * Delivery Preference - This element will appear only when Hold for pick up was requested for UPS World Wide Express Freight Shipments. If no Hold for pick up was requested, this element will not appear.
     *
     * @return string
     */
    public function getDeliveryPreference(): string
    {
        return $this->deliveryPreference;
    }
    /**
     * Delivery Preference - This element will appear only when Hold for pick up was requested for UPS World Wide Express Freight Shipments. If no Hold for pick up was requested, this element will not appear.
     *
     * @param string $deliveryPreference
     *
     * @return self
     */
    public function setDeliveryPreference(string $deliveryPreference): self
    {
        $this->deliveryPreference = $deliveryPreference;
        return $this;
    }
    /**
     * "Y" Indicates Shipment is Direct to Retail.
     *
     * @return string
     */
    public function getHoldForPickupAtUPSAccessPoint(): string
    {
        return $this->holdForPickupAtUPSAccessPoint;
    }
    /**
     * "Y" Indicates Shipment is Direct to Retail.
     *
     * @param string $holdForPickupAtUPSAccessPoint
     *
     * @return self
     */
    public function setHoldForPickupAtUPSAccessPoint(string $holdForPickupAtUPSAccessPoint): self
    {
        $this->holdForPickupAtUPSAccessPoint = $holdForPickupAtUPSAccessPoint;
        return $this;
    }
    /**
     * Information about Hold for Pickup UPS Access Point Address
     *
     * @return ManifestUAPAddress
     */
    public function getUAPAddress(): ManifestUAPAddress
    {
        return $this->uAPAddress;
    }
    /**
     * Information about Hold for Pickup UPS Access Point Address
     *
     * @param ManifestUAPAddress $uAPAddress
     *
     * @return self
     */
    public function setUAPAddress(ManifestUAPAddress $uAPAddress): self
    {
        $this->uAPAddress = $uAPAddress;
        return $this;
    }
    /**
     * "Y" Indicates Shipment is Deliver to Addressee.
     *
     * @return string
     */
    public function getDeliverToAddresseeOnlyIndicator(): string
    {
        return $this->deliverToAddresseeOnlyIndicator;
    }
    /**
     * "Y" Indicates Shipment is Deliver to Addressee.
     *
     * @param string $deliverToAddresseeOnlyIndicator
     *
     * @return self
     */
    public function setDeliverToAddresseeOnlyIndicator(string $deliverToAddresseeOnlyIndicator): self
    {
        $this->deliverToAddresseeOnlyIndicator = $deliverToAddresseeOnlyIndicator;
        return $this;
    }
    /**
     * "Y" Indicates Shipment is Cash on Delivery in Direct to Retail
     *
     * @return string
     */
    public function getUPSAccessPointCODIndicator(): string
    {
        return $this->uPSAccessPointCODIndicator;
    }
    /**
     * "Y" Indicates Shipment is Cash on Delivery in Direct to Retail
     *
     * @param string $uPSAccessPointCODIndicator
     *
     * @return self
     */
    public function setUPSAccessPointCODIndicator(string $uPSAccessPointCODIndicator): self
    {
        $this->uPSAccessPointCODIndicator = $uPSAccessPointCODIndicator;
        return $this;
    }
    /**
     * An accessorial Indicator flag: Y = Clinical Trial accessorial provided in Manifest. Spaces = Clinical Trial accessorial not provided in Manifest.
     *
     * @return string
     */
    public function getClinicalTrialIndicator(): string
    {
        return $this->clinicalTrialIndicator;
    }
    /**
     * An accessorial Indicator flag: Y = Clinical Trial accessorial provided in Manifest. Spaces = Clinical Trial accessorial not provided in Manifest.
     *
     * @param string $clinicalTrialIndicator
     *
     * @return self
     */
    public function setClinicalTrialIndicator(string $clinicalTrialIndicator): self
    {
        $this->clinicalTrialIndicator = $clinicalTrialIndicator;
        return $this;
    }
    /**
     * An unique Clinical Trial associated with the shipment provided in Manifest.
     *
     * @return string
     */
    public function getClinicalTrialIndicationNumber(): string
    {
        return $this->clinicalTrialIndicationNumber;
    }
    /**
     * An unique Clinical Trial associated with the shipment provided in Manifest.
     *
     * @param string $clinicalTrialIndicationNumber
     *
     * @return self
     */
    public function setClinicalTrialIndicationNumber(string $clinicalTrialIndicationNumber): self
    {
        $this->clinicalTrialIndicationNumber = $clinicalTrialIndicationNumber;
        return $this;
    }
    /**
     * An accessorial Indicator flag: Y = Category A Hazardous materials accessorial provided in Manifest. Spaces = Category A Hazardous materials accessorial not provided in Manifest.
     *
     * @return string
     */
    public function getCategoryAHazardousIndicator(): string
    {
        return $this->categoryAHazardousIndicator;
    }
    /**
     * An accessorial Indicator flag: Y = Category A Hazardous materials accessorial provided in Manifest. Spaces = Category A Hazardous materials accessorial not provided in Manifest.
     *
     * @param string $categoryAHazardousIndicator
     *
     * @return self
     */
    public function setCategoryAHazardousIndicator(string $categoryAHazardousIndicator): self
    {
        $this->categoryAHazardousIndicator = $categoryAHazardousIndicator;
        return $this;
    }
    /**
     * An accessorial Indicator flag: Y = Direct Delivery accessorisal provided in Manifest. Spaces = Direct Delivery accessorial not provided in Manifest.
     *
     * @return string
     */
    public function getDirectDeliveryIndicator(): string
    {
        return $this->directDeliveryIndicator;
    }
    /**
     * An accessorial Indicator flag: Y = Direct Delivery accessorisal provided in Manifest. Spaces = Direct Delivery accessorial not provided in Manifest.
     *
     * @param string $directDeliveryIndicator
     *
     * @return self
     */
    public function setDirectDeliveryIndicator(string $directDeliveryIndicator): self
    {
        $this->directDeliveryIndicator = $directDeliveryIndicator;
        return $this;
    }
    /**
     * "Y" indicates Shipment has PackageReleaseCode Accessorial.
     *
     * @return string
     */
    public function getPackageReleaseCodeIndicator(): string
    {
        return $this->packageReleaseCodeIndicator;
    }
    /**
     * "Y" indicates Shipment has PackageReleaseCode Accessorial.
     *
     * @param string $packageReleaseCodeIndicator
     *
     * @return self
     */
    public function setPackageReleaseCodeIndicator(string $packageReleaseCodeIndicator): self
    {
        $this->packageReleaseCodeIndicator = $packageReleaseCodeIndicator;
        return $this;
    }
    /**
     * "Y" indicates that a UPS Proactive Response Accessorial is provided.
     *
     * @return string
     */
    public function getProactiveResponseIndicator(): string
    {
        return $this->proactiveResponseIndicator;
    }
    /**
     * "Y" indicates that a UPS Proactive Response Accessorial is provided.
     *
     * @param string $proactiveResponseIndicator
     *
     * @return self
     */
    public function setProactiveResponseIndicator(string $proactiveResponseIndicator): self
    {
        $this->proactiveResponseIndicator = $proactiveResponseIndicator;
        return $this;
    }
    /**
     * "Y" indicates that a Heavy Goods White Glove Delivery Accessorial is provided.
     *
     * @return string
     */
    public function getWhiteGloveDeliveryIndicator(): string
    {
        return $this->whiteGloveDeliveryIndicator;
    }
    /**
     * "Y" indicates that a Heavy Goods White Glove Delivery Accessorial is provided.
     *
     * @param string $whiteGloveDeliveryIndicator
     *
     * @return self
     */
    public function setWhiteGloveDeliveryIndicator(string $whiteGloveDeliveryIndicator): self
    {
        $this->whiteGloveDeliveryIndicator = $whiteGloveDeliveryIndicator;
        return $this;
    }
    /**
     * "Y" indicates that a Heavy Goods Room of Choice Accessorial is provided.
     *
     * @return string
     */
    public function getRoomOfChoiceIndicator(): string
    {
        return $this->roomOfChoiceIndicator;
    }
    /**
     * "Y" indicates that a Heavy Goods Room of Choice Accessorial is provided.
     *
     * @param string $roomOfChoiceIndicator
     *
     * @return self
     */
    public function setRoomOfChoiceIndicator(string $roomOfChoiceIndicator): self
    {
        $this->roomOfChoiceIndicator = $roomOfChoiceIndicator;
        return $this;
    }
    /**
     * "Y" indicates that a Heavy Goods Installation Delivery Accessorial is provided.
     *
     * @return string
     */
    public function getInstallationDeliveryIndicator(): string
    {
        return $this->installationDeliveryIndicator;
    }
    /**
     * "Y" indicates that a Heavy Goods Installation Delivery Accessorial is provided.
     *
     * @param string $installationDeliveryIndicator
     *
     * @return self
     */
    public function setInstallationDeliveryIndicator(string $installationDeliveryIndicator): self
    {
        $this->installationDeliveryIndicator = $installationDeliveryIndicator;
        return $this;
    }
    /**
     * "Y" indicates that a Heavy Goods Item Disposal Accessorial is provided.
     *
     * @return string
     */
    public function getItemDisposalIndicator(): string
    {
        return $this->itemDisposalIndicator;
    }
    /**
     * "Y" indicates that a Heavy Goods Item Disposal Accessorial is provided.
     *
     * @param string $itemDisposalIndicator
     *
     * @return self
     */
    public function setItemDisposalIndicator(string $itemDisposalIndicator): self
    {
        $this->itemDisposalIndicator = $itemDisposalIndicator;
        return $this;
    }
    /**
     * Lead Tracking Number in shipment
     *
     * @return string
     */
    public function getLeadShipmentTrackingNumber(): string
    {
        return $this->leadShipmentTrackingNumber;
    }
    /**
     * Lead Tracking Number in shipment
     *
     * @param string $leadShipmentTrackingNumber
     *
     * @return self
     */
    public function setLeadShipmentTrackingNumber(string $leadShipmentTrackingNumber): self
    {
        $this->leadShipmentTrackingNumber = $leadShipmentTrackingNumber;
        return $this;
    }
    /**
     * "Y"  indicates that a SaturdayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @return string
     */
    public function getSaturdayNonPremiumCommercialDeliveryIndicator(): string
    {
        return $this->saturdayNonPremiumCommercialDeliveryIndicator;
    }
    /**
     * "Y"  indicates that a SaturdayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @param string $saturdayNonPremiumCommercialDeliveryIndicator
     *
     * @return self
     */
    public function setSaturdayNonPremiumCommercialDeliveryIndicator(string $saturdayNonPremiumCommercialDeliveryIndicator): self
    {
        $this->saturdayNonPremiumCommercialDeliveryIndicator = $saturdayNonPremiumCommercialDeliveryIndicator;
        return $this;
    }
    /**
     * "Y"  indicates that a SundayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @return string
     */
    public function getSundayNonPremiumCommercialDeliveryIndicator(): string
    {
        return $this->sundayNonPremiumCommercialDeliveryIndicator;
    }
    /**
     * "Y"  indicates that a SundayNonPremiumCommercialDeliveryIndicator is provided.
     *
     * @param string $sundayNonPremiumCommercialDeliveryIndicator
     *
     * @return self
     */
    public function setSundayNonPremiumCommercialDeliveryIndicator(string $sundayNonPremiumCommercialDeliveryIndicator): self
    {
        $this->sundayNonPremiumCommercialDeliveryIndicator = $sundayNonPremiumCommercialDeliveryIndicator;
        return $this;
    }
    /**
     * "Y" indicates that the UPS Premier accessorial is provided.
     *
     * @return string
     */
    public function getUPSPremierAccessorialIndicator(): string
    {
        return $this->uPSPremierAccessorialIndicator;
    }
    /**
     * "Y" indicates that the UPS Premier accessorial is provided.
     *
     * @param string $uPSPremierAccessorialIndicator
     *
     * @return self
     */
    public function setUPSPremierAccessorialIndicator(string $uPSPremierAccessorialIndicator): self
    {
        $this->uPSPremierAccessorialIndicator = $uPSPremierAccessorialIndicator;
        return $this;
    }
    /**
     * Indicates the UPS Premier category applied to the package Valid values:
     * - 'PRS' – UPS Premier Silver
     * - 'PRG' – UPS Premier Gold
     * - 'PRP' - UPS Premier Platinum
     *
     * @return string
     */
    public function getUPSPremierCategoryCode(): string
    {
        return $this->uPSPremierCategoryCode;
    }
    /**
     * Indicates the UPS Premier category applied to the package Valid values:
     * - 'PRS' – UPS Premier Silver
     * - 'PRG' – UPS Premier Gold
     * - 'PRP' - UPS Premier Platinum
     *
     * @param string $uPSPremierCategoryCode
     *
     * @return self
     */
    public function setUPSPremierCategoryCode(string $uPSPremierCategoryCode): self
    {
        $this->uPSPremierCategoryCode = $uPSPremierCategoryCode;
        return $this;
    }
}