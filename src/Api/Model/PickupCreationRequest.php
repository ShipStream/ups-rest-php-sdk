<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCreationRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Common element for all services
     *
     * @var PickupCreationRequestRequest
     */
    public PickupCreationRequestRequest $request;
    /**
     * Indicates whether to rate the on-callpickup or not.
     * Valid values:
     * Y = Rate this pickup
     * N = Do not rate this pickup (default)
     *
     * @var string
     */
    public string $ratePickupIndicator;
    /**
     * Rate Type with which pickup is rated. Possible RateChart values for different regions will be:
     * 
     * US 48 origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     * 
     *  Alaska/Hawaii origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     * 
     * All Other origins:
     * - 1 – Rates
     * - 5 - Regional Rates
     * - 6 - General List Rates.
     * 
     * 3 and 4 do not apply
     * 
     *
     * @var string
     */
    public string $rateChartType;
    /**
     * Indicates whether to return detailed taxes for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with taxes
     * N = Do not rate this pickup with taxes (default)
     *
     * @var string
     */
    public string $taxInformationIndicator;
    /**
     * Indicates whether to return user level promo discount for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with user level promo discount
     * N = Do not rate this pickup with user level promo discount(default)
     *
     * @var string
     */
    public string $userLevelDiscountIndicator;
    /**
     * On-call pickup shipper or requestor information.   Must provide when choose to pay the pickup by shipper account number, BillThirdParty account number, or BillReceiver account number.
     * It is optional if the shipper chooses any other payment method. However, it is highly recommended to provide if available.
     *
     * @var PickupCreationRequestShipper
     */
    public PickupCreationRequestShipper $shipper;
    /**
     * The container of desired pickup date
     *
     * @var PickupCreationRequestPickupDateInfo
     */
    public PickupCreationRequestPickupDateInfo $pickupDateInfo;
    /**
     * The container of pickup address.
     *
     * @var PickupCreationRequestPickupAddress
     */
    public PickupCreationRequestPickupAddress $pickupAddress;
    /**
     * Indicates if pickup address is a different address than that specified in a customer's profile.
     * Valid values:
     * Y = Alternate address
     * N = Original pickup address (default)
     *
     * @var string
     */
    public string $alternateAddressIndicator;
    /**
     * @var list<PickupCreationRequestPickupPiece>
     */
    public array $pickupPiece;
    /**
     * Container for the total weight of all the items.
     *
     * @var PickupCreationRequestTotalWeight
     */
    public PickupCreationRequestTotalWeight $totalWeight;
    /**
     * Indicates if at least any package is over 70 lbs or 32 kgs.
     * Valid values:
     * Y = Over weight
     * N = Not over weight (default)  Not required for WWEF service.
     *
     * @var string
     */
    public string $overweightIndicator;
    /**
     * @var list<PickupCreationRequestTrackingData>
     */
    public array $trackingData;
    /**
     * Container for Tracking Number with its associated reference numbers.  This container should be populated to provide visibility into shipment tied to pickup being scheduled.  TrackingDataWithReferenceNumber and TrackingData container cannot be present at the same time.
     *
     * @var PickupCreationRequestTrackingDataWithReferenceNumber
     */
    public PickupCreationRequestTrackingDataWithReferenceNumber $trackingDataWithReferenceNumber;
    /**
     * The payment method to pay for this on call pickup.
     * 00 = No payment needed
     * 01 = Pay by shipper account
     * 03 = Pay by charge card
     * 04 = Pay by 1Z tracking number
     * 05 = Pay by check or money order
     * 06 = Cash(applicable only for these countries - BE,FR,DE,IT,MX,NL,PL,ES,GB,CZ,HU,FI,NO)
     * 07=Pay by PayPal
     * Refer to Appendix # for valid payment methods for CZ, HU, FI and NO
     *   For countries and (or) zip codes where pickup is free of charge, please submit 00, means no payment needed as payment method.
     * - If 01 is the payment method, then ShipperAccountNumber and ShipperAccount CountryCode must be provided.
     * - If 03 is selected, then CreditCard information should be provided.
     * - If 04 is selected, then the shipper agreed to pay for the pickup packages.
     * - If 05 is selected, then the shipper will pay for the pickup packages with a check or money order.
     *
     * @var string
     */
    public string $paymentMethod;
    /**
     * Special handling instruction from the customer
     *
     * @var string
     */
    public string $specialInstruction;
    /**
     * Information entered by a customer for Privileged reference
     *
     * @var string
     */
    public string $referenceNumber;
    /**
     * Container will be used to indicate Service options, add optional Original service center, destination address and shipment details related to the UPS Worldwide Express Freight and UPS Worldwide Express Freight Midday.
     *
     * @var PickupCreationRequestFreightOptions
     */
    public PickupCreationRequestFreightOptions $freightOptions;
    /**
     * Service Category.
     * Applicable to the following countries:
     * BE, FR, DE, IT, MX, NL, PL, ES, GB
     * Valid values:
     * 01 - domestic (default)
     * 02 - international
     * 03 - transborder
     *
     * @var string
     */
    public string $serviceCategory;
    /**
     * Describes the type of cash funds that the driver will collect.
     * Applicable to the following countries:
     * BE,FR,DE,IT,MX,NL,PL,ES,GB
     * Valid values:
     * 01 - Pickup only (default)
     * 02 - Transportation only
     * 03 - Pickup and Transportation
     *
     * @var string
     */
    public string $cashType;
    /**
     * This element should be set to "Y" in the request to indicate that user has pre-printed shipping labels for all the packages, otherwise this will be treated as false.
     *
     * @var string
     */
    public string $shippingLabelsAvailable;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'ratePickupIndicator' => 'RatePickupIndicator', 'rateChartType' => 'RateChartType', 'taxInformationIndicator' => 'TaxInformationIndicator', 'userLevelDiscountIndicator' => 'UserLevelDiscountIndicator', 'shipper' => 'Shipper', 'pickupDateInfo' => 'PickupDateInfo', 'pickupAddress' => 'PickupAddress', 'alternateAddressIndicator' => 'AlternateAddressIndicator', 'pickupPiece' => 'PickupPiece', 'totalWeight' => 'TotalWeight', 'overweightIndicator' => 'OverweightIndicator', 'trackingData' => 'TrackingData', 'trackingDataWithReferenceNumber' => 'TrackingDataWithReferenceNumber', 'paymentMethod' => 'PaymentMethod', 'specialInstruction' => 'SpecialInstruction', 'referenceNumber' => 'ReferenceNumber', 'freightOptions' => 'FreightOptions', 'serviceCategory' => 'ServiceCategory', 'cashType' => 'CashType', 'shippingLabelsAvailable' => 'ShippingLabelsAvailable'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Common element for all services
     *
     * @return PickupCreationRequestRequest
     */
    public function getRequest(): PickupCreationRequestRequest
    {
        return $this->request;
    }
    /**
     * Common element for all services
     *
     * @param PickupCreationRequestRequest $request
     *
     * @return self
     */
    public function setRequest(PickupCreationRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Indicates whether to rate the on-callpickup or not.
     * Valid values:
     * Y = Rate this pickup
     * N = Do not rate this pickup (default)
     *
     * @return string
     */
    public function getRatePickupIndicator(): string
    {
        return $this->ratePickupIndicator;
    }
    /**
     * Indicates whether to rate the on-callpickup or not.
     * Valid values:
     * Y = Rate this pickup
     * N = Do not rate this pickup (default)
     *
     * @param string $ratePickupIndicator
     *
     * @return self
     */
    public function setRatePickupIndicator(string $ratePickupIndicator): self
    {
        $this->ratePickupIndicator = $ratePickupIndicator;
        return $this;
    }
    /**
     * Rate Type with which pickup is rated. Possible RateChart values for different regions will be:
     *
     * US 48 origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     *
     *  Alaska/Hawaii origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     *
     * All Other origins:
     * - 1 – Rates
     * - 5 - Regional Rates
     * - 6 - General List Rates.
     *
     * 3 and 4 do not apply
     *
     * @return string
     */
    public function getRateChartType(): string
    {
        return $this->rateChartType;
    }
    /**
     * Rate Type with which pickup is rated. Possible RateChart values for different regions will be:
     *
     * US 48 origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     *
     *  Alaska/Hawaii origin:
     * - 1 – Daily Rates
     * - 3 – Standard List Rates
     * - 4 – Retail Rates.
     *
     * All Other origins:
     * - 1 – Rates
     * - 5 - Regional Rates
     * - 6 - General List Rates.
     *
     * 3 and 4 do not apply
     *
     * @param string $rateChartType
     *
     * @return self
     */
    public function setRateChartType(string $rateChartType): self
    {
        $this->rateChartType = $rateChartType;
        return $this;
    }
    /**
     * Indicates whether to return detailed taxes for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with taxes
     * N = Do not rate this pickup with taxes (default)
     *
     * @return string
     */
    public function getTaxInformationIndicator(): string
    {
        return $this->taxInformationIndicator;
    }
    /**
     * Indicates whether to return detailed taxes for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with taxes
     * N = Do not rate this pickup with taxes (default)
     *
     * @param string $taxInformationIndicator
     *
     * @return self
     */
    public function setTaxInformationIndicator(string $taxInformationIndicator): self
    {
        $this->taxInformationIndicator = $taxInformationIndicator;
        return $this;
    }
    /**
     * Indicates whether to return user level promo discount for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with user level promo discount
     * N = Do not rate this pickup with user level promo discount(default)
     *
     * @return string
     */
    public function getUserLevelDiscountIndicator(): string
    {
        return $this->userLevelDiscountIndicator;
    }
    /**
     * Indicates whether to return user level promo discount for the on-callpickups.
     * Valid values:
     * Y = Rate this pickup with user level promo discount
     * N = Do not rate this pickup with user level promo discount(default)
     *
     * @param string $userLevelDiscountIndicator
     *
     * @return self
     */
    public function setUserLevelDiscountIndicator(string $userLevelDiscountIndicator): self
    {
        $this->userLevelDiscountIndicator = $userLevelDiscountIndicator;
        return $this;
    }
    /**
     * On-call pickup shipper or requestor information.   Must provide when choose to pay the pickup by shipper account number, BillThirdParty account number, or BillReceiver account number.
     * It is optional if the shipper chooses any other payment method. However, it is highly recommended to provide if available.
     *
     * @return PickupCreationRequestShipper
     */
    public function getShipper(): PickupCreationRequestShipper
    {
        return $this->shipper;
    }
    /**
     * On-call pickup shipper or requestor information.   Must provide when choose to pay the pickup by shipper account number, BillThirdParty account number, or BillReceiver account number.
     * It is optional if the shipper chooses any other payment method. However, it is highly recommended to provide if available.
     *
     * @param PickupCreationRequestShipper $shipper
     *
     * @return self
     */
    public function setShipper(PickupCreationRequestShipper $shipper): self
    {
        $this->shipper = $shipper;
        return $this;
    }
    /**
     * The container of desired pickup date
     *
     * @return PickupCreationRequestPickupDateInfo
     */
    public function getPickupDateInfo(): PickupCreationRequestPickupDateInfo
    {
        return $this->pickupDateInfo;
    }
    /**
     * The container of desired pickup date
     *
     * @param PickupCreationRequestPickupDateInfo $pickupDateInfo
     *
     * @return self
     */
    public function setPickupDateInfo(PickupCreationRequestPickupDateInfo $pickupDateInfo): self
    {
        $this->pickupDateInfo = $pickupDateInfo;
        return $this;
    }
    /**
     * The container of pickup address.
     *
     * @return PickupCreationRequestPickupAddress
     */
    public function getPickupAddress(): PickupCreationRequestPickupAddress
    {
        return $this->pickupAddress;
    }
    /**
     * The container of pickup address.
     *
     * @param PickupCreationRequestPickupAddress $pickupAddress
     *
     * @return self
     */
    public function setPickupAddress(PickupCreationRequestPickupAddress $pickupAddress): self
    {
        $this->pickupAddress = $pickupAddress;
        return $this;
    }
    /**
     * Indicates if pickup address is a different address than that specified in a customer's profile.
     * Valid values:
     * Y = Alternate address
     * N = Original pickup address (default)
     *
     * @return string
     */
    public function getAlternateAddressIndicator(): string
    {
        return $this->alternateAddressIndicator;
    }
    /**
     * Indicates if pickup address is a different address than that specified in a customer's profile.
     * Valid values:
     * Y = Alternate address
     * N = Original pickup address (default)
     *
     * @param string $alternateAddressIndicator
     *
     * @return self
     */
    public function setAlternateAddressIndicator(string $alternateAddressIndicator): self
    {
        $this->alternateAddressIndicator = $alternateAddressIndicator;
        return $this;
    }
    /**
     * @return list<PickupCreationRequestPickupPiece>
     */
    public function getPickupPiece(): array
    {
        return $this->pickupPiece;
    }
    /**
     * @param list<PickupCreationRequestPickupPiece> $pickupPiece
     *
     * @return self
     */
    public function setPickupPiece(array $pickupPiece): self
    {
        $this->pickupPiece = $pickupPiece;
        return $this;
    }
    /**
     * Container for the total weight of all the items.
     *
     * @return PickupCreationRequestTotalWeight
     */
    public function getTotalWeight(): PickupCreationRequestTotalWeight
    {
        return $this->totalWeight;
    }
    /**
     * Container for the total weight of all the items.
     *
     * @param PickupCreationRequestTotalWeight $totalWeight
     *
     * @return self
     */
    public function setTotalWeight(PickupCreationRequestTotalWeight $totalWeight): self
    {
        $this->totalWeight = $totalWeight;
        return $this;
    }
    /**
     * Indicates if at least any package is over 70 lbs or 32 kgs.
     * Valid values:
     * Y = Over weight
     * N = Not over weight (default)  Not required for WWEF service.
     *
     * @return string
     */
    public function getOverweightIndicator(): string
    {
        return $this->overweightIndicator;
    }
    /**
     * Indicates if at least any package is over 70 lbs or 32 kgs.
     * Valid values:
     * Y = Over weight
     * N = Not over weight (default)  Not required for WWEF service.
     *
     * @param string $overweightIndicator
     *
     * @return self
     */
    public function setOverweightIndicator(string $overweightIndicator): self
    {
        $this->overweightIndicator = $overweightIndicator;
        return $this;
    }
    /**
     * @return list<PickupCreationRequestTrackingData>
     */
    public function getTrackingData(): array
    {
        return $this->trackingData;
    }
    /**
     * @param list<PickupCreationRequestTrackingData> $trackingData
     *
     * @return self
     */
    public function setTrackingData(array $trackingData): self
    {
        $this->trackingData = $trackingData;
        return $this;
    }
    /**
     * Container for Tracking Number with its associated reference numbers.  This container should be populated to provide visibility into shipment tied to pickup being scheduled.  TrackingDataWithReferenceNumber and TrackingData container cannot be present at the same time.
     *
     * @return PickupCreationRequestTrackingDataWithReferenceNumber
     */
    public function getTrackingDataWithReferenceNumber(): PickupCreationRequestTrackingDataWithReferenceNumber
    {
        return $this->trackingDataWithReferenceNumber;
    }
    /**
     * Container for Tracking Number with its associated reference numbers.  This container should be populated to provide visibility into shipment tied to pickup being scheduled.  TrackingDataWithReferenceNumber and TrackingData container cannot be present at the same time.
     *
     * @param PickupCreationRequestTrackingDataWithReferenceNumber $trackingDataWithReferenceNumber
     *
     * @return self
     */
    public function setTrackingDataWithReferenceNumber(PickupCreationRequestTrackingDataWithReferenceNumber $trackingDataWithReferenceNumber): self
    {
        $this->trackingDataWithReferenceNumber = $trackingDataWithReferenceNumber;
        return $this;
    }
    /**
     * The payment method to pay for this on call pickup.
     * 00 = No payment needed
     * 01 = Pay by shipper account
     * 03 = Pay by charge card
     * 04 = Pay by 1Z tracking number
     * 05 = Pay by check or money order
     * 06 = Cash(applicable only for these countries - BE,FR,DE,IT,MX,NL,PL,ES,GB,CZ,HU,FI,NO)
     * 07=Pay by PayPal
     * Refer to Appendix # for valid payment methods for CZ, HU, FI and NO
     *   For countries and (or) zip codes where pickup is free of charge, please submit 00, means no payment needed as payment method.
     * - If 01 is the payment method, then ShipperAccountNumber and ShipperAccount CountryCode must be provided.
     * - If 03 is selected, then CreditCard information should be provided.
     * - If 04 is selected, then the shipper agreed to pay for the pickup packages.
     * - If 05 is selected, then the shipper will pay for the pickup packages with a check or money order.
     *
     * @return string
     */
    public function getPaymentMethod(): string
    {
        return $this->paymentMethod;
    }
    /**
     * The payment method to pay for this on call pickup.
     * 00 = No payment needed
     * 01 = Pay by shipper account
     * 03 = Pay by charge card
     * 04 = Pay by 1Z tracking number
     * 05 = Pay by check or money order
     * 06 = Cash(applicable only for these countries - BE,FR,DE,IT,MX,NL,PL,ES,GB,CZ,HU,FI,NO)
     * 07=Pay by PayPal
     * Refer to Appendix # for valid payment methods for CZ, HU, FI and NO
     *   For countries and (or) zip codes where pickup is free of charge, please submit 00, means no payment needed as payment method.
     * - If 01 is the payment method, then ShipperAccountNumber and ShipperAccount CountryCode must be provided.
     * - If 03 is selected, then CreditCard information should be provided.
     * - If 04 is selected, then the shipper agreed to pay for the pickup packages.
     * - If 05 is selected, then the shipper will pay for the pickup packages with a check or money order.
     *
     * @param string $paymentMethod
     *
     * @return self
     */
    public function setPaymentMethod(string $paymentMethod): self
    {
        $this->paymentMethod = $paymentMethod;
        return $this;
    }
    /**
     * Special handling instruction from the customer
     *
     * @return string
     */
    public function getSpecialInstruction(): string
    {
        return $this->specialInstruction;
    }
    /**
     * Special handling instruction from the customer
     *
     * @param string $specialInstruction
     *
     * @return self
     */
    public function setSpecialInstruction(string $specialInstruction): self
    {
        $this->specialInstruction = $specialInstruction;
        return $this;
    }
    /**
     * Information entered by a customer for Privileged reference
     *
     * @return string
     */
    public function getReferenceNumber(): string
    {
        return $this->referenceNumber;
    }
    /**
     * Information entered by a customer for Privileged reference
     *
     * @param string $referenceNumber
     *
     * @return self
     */
    public function setReferenceNumber(string $referenceNumber): self
    {
        $this->referenceNumber = $referenceNumber;
        return $this;
    }
    /**
     * Container will be used to indicate Service options, add optional Original service center, destination address and shipment details related to the UPS Worldwide Express Freight and UPS Worldwide Express Freight Midday.
     *
     * @return PickupCreationRequestFreightOptions
     */
    public function getFreightOptions(): PickupCreationRequestFreightOptions
    {
        return $this->freightOptions;
    }
    /**
     * Container will be used to indicate Service options, add optional Original service center, destination address and shipment details related to the UPS Worldwide Express Freight and UPS Worldwide Express Freight Midday.
     *
     * @param PickupCreationRequestFreightOptions $freightOptions
     *
     * @return self
     */
    public function setFreightOptions(PickupCreationRequestFreightOptions $freightOptions): self
    {
        $this->freightOptions = $freightOptions;
        return $this;
    }
    /**
     * Service Category.
     * Applicable to the following countries:
     * BE, FR, DE, IT, MX, NL, PL, ES, GB
     * Valid values:
     * 01 - domestic (default)
     * 02 - international
     * 03 - transborder
     *
     * @return string
     */
    public function getServiceCategory(): string
    {
        return $this->serviceCategory;
    }
    /**
     * Service Category.
     * Applicable to the following countries:
     * BE, FR, DE, IT, MX, NL, PL, ES, GB
     * Valid values:
     * 01 - domestic (default)
     * 02 - international
     * 03 - transborder
     *
     * @param string $serviceCategory
     *
     * @return self
     */
    public function setServiceCategory(string $serviceCategory): self
    {
        $this->serviceCategory = $serviceCategory;
        return $this;
    }
    /**
     * Describes the type of cash funds that the driver will collect.
     * Applicable to the following countries:
     * BE,FR,DE,IT,MX,NL,PL,ES,GB
     * Valid values:
     * 01 - Pickup only (default)
     * 02 - Transportation only
     * 03 - Pickup and Transportation
     *
     * @return string
     */
    public function getCashType(): string
    {
        return $this->cashType;
    }
    /**
     * Describes the type of cash funds that the driver will collect.
     * Applicable to the following countries:
     * BE,FR,DE,IT,MX,NL,PL,ES,GB
     * Valid values:
     * 01 - Pickup only (default)
     * 02 - Transportation only
     * 03 - Pickup and Transportation
     *
     * @param string $cashType
     *
     * @return self
     */
    public function setCashType(string $cashType): self
    {
        $this->cashType = $cashType;
        return $this;
    }
    /**
     * This element should be set to "Y" in the request to indicate that user has pre-printed shipping labels for all the packages, otherwise this will be treated as false.
     *
     * @return string
     */
    public function getShippingLabelsAvailable(): string
    {
        return $this->shippingLabelsAvailable;
    }
    /**
     * This element should be set to "Y" in the request to indicate that user has pre-printed shipping labels for all the packages, otherwise this will be treated as false.
     *
     * @param string $shippingLabelsAvailable
     *
     * @return self
     */
    public function setShippingLabelsAvailable(string $shippingLabelsAvailable): self
    {
        $this->shippingLabelsAvailable = $shippingLabelsAvailable;
        return $this;
    }
}