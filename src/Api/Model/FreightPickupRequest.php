<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Freight Pickup Request Container.
     *
     * @var FreightPickupRequestRequest
     */
    public FreightPickupRequestRequest $request;
    /**
     * Confirmation number of pickup ground freight shipment to modify.� Only use if requesting a pickup modification.
     * If this element is populated, it must contain a valid confirmation number and all previously supplied populated elements in the original request must be present.
     *
     * @var string
     */
    public string $pickupRequestConfirmationNumber;
    /**
     * Destinations postal code.
     *
     * @var string
     */
    public string $destinationPostalCode;
    /**
     * Destinations country code.
     *
     * @var string
     */
    public string $destinationCountryCode;
    /**
     * Requester Container. Also referred to as caller.
     *
     * @var FreightPickupRequestRequester
     */
    public FreightPickupRequestRequester $requester;
    /**
     * ShipFrom Container.
     *
     * @var FreightPickupRequestShipFrom
     */
    public FreightPickupRequestShipFrom $shipFrom;
    /**
     * ShipTo Container.  Must be populated if request is a Pickup Notifications for LTL request and BOLID does not exist in the request.
     *
     * @var FreightPickupRequestShipTo
     */
    public FreightPickupRequestShipTo $shipTo;
    /**
     * Date of the Pickup.
     * Format:YYYYMMDD
     *
     * @var string
     */
    public string $pickupDate;
    /**
     * The earliest time a shipment is ready to be picked up.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @var string
     */
    public string $earliestTimeReady;
    /**
     * The latest time a shipment can be picked up. Can be also referred as the Closing Time for a pickup time window.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @var string
     */
    public string $latestTimeReady;
    /**
     * ShipmentServiceOptions container.
     *
     * @var FreightPickupRequestShipmentServiceOptions
     */
    public FreightPickupRequestShipmentServiceOptions $shipmentServiceOptions;
    /**
     * @var list<FreightPickupRequestShipmentDetail>
     */
    public array $shipmentDetail;
    /**
     * ExistingShipmentID Container.
     * Request will contain either ShipmentDetail or ExistingShipmentID container. Not both.
     *
     * @var FreightPickupRequestExistingShipmentID
     */
    public FreightPickupRequestExistingShipmentID $existingShipmentID;
    /**
     * An identifier associated to the pickup request when the user elects to include Pickup Notifications for LTL.
     *
     * @var FreightPickupRequestPOM
     */
    public FreightPickupRequestPOM $pOM;
    /**
     * Pickup Instructions.
     *
     * @var string
     */
    public string $pickupInstructions;
    /**
     * The location of the freight.
     * Example: Loading Dock A
     *
     * @var string
     */
    public string $additionalComments;
    /**
     * Handling Instructions text
     *
     * @var string
     */
    public string $handlingInstructions;
    /**
     * Special Instructions text
     *
     * @var string
     */
    public string $specialInstructions;
    /**
     * Delivery Instructions text
     *
     * @var string
     */
    public string $deliveryInstructions;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'pickupRequestConfirmationNumber' => 'PickupRequestConfirmationNumber', 'destinationPostalCode' => 'DestinationPostalCode', 'destinationCountryCode' => 'DestinationCountryCode', 'requester' => 'Requester', 'shipFrom' => 'ShipFrom', 'shipTo' => 'ShipTo', 'pickupDate' => 'PickupDate', 'earliestTimeReady' => 'EarliestTimeReady', 'latestTimeReady' => 'LatestTimeReady', 'shipmentServiceOptions' => 'ShipmentServiceOptions', 'shipmentDetail' => 'ShipmentDetail', 'existingShipmentID' => 'ExistingShipmentID', 'pOM' => 'POM', 'pickupInstructions' => 'PickupInstructions', 'additionalComments' => 'AdditionalComments', 'handlingInstructions' => 'HandlingInstructions', 'specialInstructions' => 'SpecialInstructions', 'deliveryInstructions' => 'DeliveryInstructions'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Freight Pickup Request Container.
     *
     * @return FreightPickupRequestRequest
     */
    public function getRequest(): FreightPickupRequestRequest
    {
        return $this->request;
    }
    /**
     * Freight Pickup Request Container.
     *
     * @param FreightPickupRequestRequest $request
     *
     * @return self
     */
    public function setRequest(FreightPickupRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * Confirmation number of pickup ground freight shipment to modify.� Only use if requesting a pickup modification.
     * If this element is populated, it must contain a valid confirmation number and all previously supplied populated elements in the original request must be present.
     *
     * @return string
     */
    public function getPickupRequestConfirmationNumber(): string
    {
        return $this->pickupRequestConfirmationNumber;
    }
    /**
     * Confirmation number of pickup ground freight shipment to modify.� Only use if requesting a pickup modification.
     * If this element is populated, it must contain a valid confirmation number and all previously supplied populated elements in the original request must be present.
     *
     * @param string $pickupRequestConfirmationNumber
     *
     * @return self
     */
    public function setPickupRequestConfirmationNumber(string $pickupRequestConfirmationNumber): self
    {
        $this->pickupRequestConfirmationNumber = $pickupRequestConfirmationNumber;
        return $this;
    }
    /**
     * Destinations postal code.
     *
     * @return string
     */
    public function getDestinationPostalCode(): string
    {
        return $this->destinationPostalCode;
    }
    /**
     * Destinations postal code.
     *
     * @param string $destinationPostalCode
     *
     * @return self
     */
    public function setDestinationPostalCode(string $destinationPostalCode): self
    {
        $this->destinationPostalCode = $destinationPostalCode;
        return $this;
    }
    /**
     * Destinations country code.
     *
     * @return string
     */
    public function getDestinationCountryCode(): string
    {
        return $this->destinationCountryCode;
    }
    /**
     * Destinations country code.
     *
     * @param string $destinationCountryCode
     *
     * @return self
     */
    public function setDestinationCountryCode(string $destinationCountryCode): self
    {
        $this->destinationCountryCode = $destinationCountryCode;
        return $this;
    }
    /**
     * Requester Container. Also referred to as caller.
     *
     * @return FreightPickupRequestRequester
     */
    public function getRequester(): FreightPickupRequestRequester
    {
        return $this->requester;
    }
    /**
     * Requester Container. Also referred to as caller.
     *
     * @param FreightPickupRequestRequester $requester
     *
     * @return self
     */
    public function setRequester(FreightPickupRequestRequester $requester): self
    {
        $this->requester = $requester;
        return $this;
    }
    /**
     * ShipFrom Container.
     *
     * @return FreightPickupRequestShipFrom
     */
    public function getShipFrom(): FreightPickupRequestShipFrom
    {
        return $this->shipFrom;
    }
    /**
     * ShipFrom Container.
     *
     * @param FreightPickupRequestShipFrom $shipFrom
     *
     * @return self
     */
    public function setShipFrom(FreightPickupRequestShipFrom $shipFrom): self
    {
        $this->shipFrom = $shipFrom;
        return $this;
    }
    /**
     * ShipTo Container.  Must be populated if request is a Pickup Notifications for LTL request and BOLID does not exist in the request.
     *
     * @return FreightPickupRequestShipTo
     */
    public function getShipTo(): FreightPickupRequestShipTo
    {
        return $this->shipTo;
    }
    /**
     * ShipTo Container.  Must be populated if request is a Pickup Notifications for LTL request and BOLID does not exist in the request.
     *
     * @param FreightPickupRequestShipTo $shipTo
     *
     * @return self
     */
    public function setShipTo(FreightPickupRequestShipTo $shipTo): self
    {
        $this->shipTo = $shipTo;
        return $this;
    }
    /**
     * Date of the Pickup.
     * Format:YYYYMMDD
     *
     * @return string
     */
    public function getPickupDate(): string
    {
        return $this->pickupDate;
    }
    /**
     * Date of the Pickup.
     * Format:YYYYMMDD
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
     * The earliest time a shipment is ready to be picked up.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @return string
     */
    public function getEarliestTimeReady(): string
    {
        return $this->earliestTimeReady;
    }
    /**
     * The earliest time a shipment is ready to be picked up.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @param string $earliestTimeReady
     *
     * @return self
     */
    public function setEarliestTimeReady(string $earliestTimeReady): self
    {
        $this->earliestTimeReady = $earliestTimeReady;
        return $this;
    }
    /**
     * The latest time a shipment can be picked up. Can be also referred as the Closing Time for a pickup time window.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @return string
     */
    public function getLatestTimeReady(): string
    {
        return $this->latestTimeReady;
    }
    /**
     * The latest time a shipment can be picked up. Can be also referred as the Closing Time for a pickup time window.
     * The time is on a 24 hour clock.
     * Format: HHMM
     * HH = Hour values 00 to 23
     * MM = Minute values 00 to 59
     *
     * @param string $latestTimeReady
     *
     * @return self
     */
    public function setLatestTimeReady(string $latestTimeReady): self
    {
        $this->latestTimeReady = $latestTimeReady;
        return $this;
    }
    /**
     * ShipmentServiceOptions container.
     *
     * @return FreightPickupRequestShipmentServiceOptions
     */
    public function getShipmentServiceOptions(): FreightPickupRequestShipmentServiceOptions
    {
        return $this->shipmentServiceOptions;
    }
    /**
     * ShipmentServiceOptions container.
     *
     * @param FreightPickupRequestShipmentServiceOptions $shipmentServiceOptions
     *
     * @return self
     */
    public function setShipmentServiceOptions(FreightPickupRequestShipmentServiceOptions $shipmentServiceOptions): self
    {
        $this->shipmentServiceOptions = $shipmentServiceOptions;
        return $this;
    }
    /**
     * @return list<FreightPickupRequestShipmentDetail>
     */
    public function getShipmentDetail(): array
    {
        return $this->shipmentDetail;
    }
    /**
     * @param list<FreightPickupRequestShipmentDetail> $shipmentDetail
     *
     * @return self
     */
    public function setShipmentDetail(array $shipmentDetail): self
    {
        $this->shipmentDetail = $shipmentDetail;
        return $this;
    }
    /**
     * ExistingShipmentID Container.
     * Request will contain either ShipmentDetail or ExistingShipmentID container. Not both.
     *
     * @return FreightPickupRequestExistingShipmentID
     */
    public function getExistingShipmentID(): FreightPickupRequestExistingShipmentID
    {
        return $this->existingShipmentID;
    }
    /**
     * ExistingShipmentID Container.
     * Request will contain either ShipmentDetail or ExistingShipmentID container. Not both.
     *
     * @param FreightPickupRequestExistingShipmentID $existingShipmentID
     *
     * @return self
     */
    public function setExistingShipmentID(FreightPickupRequestExistingShipmentID $existingShipmentID): self
    {
        $this->existingShipmentID = $existingShipmentID;
        return $this;
    }
    /**
     * An identifier associated to the pickup request when the user elects to include Pickup Notifications for LTL.
     *
     * @return FreightPickupRequestPOM
     */
    public function getPOM(): FreightPickupRequestPOM
    {
        return $this->pOM;
    }
    /**
     * An identifier associated to the pickup request when the user elects to include Pickup Notifications for LTL.
     *
     * @param FreightPickupRequestPOM $pOM
     *
     * @return self
     */
    public function setPOM(FreightPickupRequestPOM $pOM): self
    {
        $this->pOM = $pOM;
        return $this;
    }
    /**
     * Pickup Instructions.
     *
     * @return string
     */
    public function getPickupInstructions(): string
    {
        return $this->pickupInstructions;
    }
    /**
     * Pickup Instructions.
     *
     * @param string $pickupInstructions
     *
     * @return self
     */
    public function setPickupInstructions(string $pickupInstructions): self
    {
        $this->pickupInstructions = $pickupInstructions;
        return $this;
    }
    /**
     * The location of the freight.
     * Example: Loading Dock A
     *
     * @return string
     */
    public function getAdditionalComments(): string
    {
        return $this->additionalComments;
    }
    /**
     * The location of the freight.
     * Example: Loading Dock A
     *
     * @param string $additionalComments
     *
     * @return self
     */
    public function setAdditionalComments(string $additionalComments): self
    {
        $this->additionalComments = $additionalComments;
        return $this;
    }
    /**
     * Handling Instructions text
     *
     * @return string
     */
    public function getHandlingInstructions(): string
    {
        return $this->handlingInstructions;
    }
    /**
     * Handling Instructions text
     *
     * @param string $handlingInstructions
     *
     * @return self
     */
    public function setHandlingInstructions(string $handlingInstructions): self
    {
        $this->handlingInstructions = $handlingInstructions;
        return $this;
    }
    /**
     * Special Instructions text
     *
     * @return string
     */
    public function getSpecialInstructions(): string
    {
        return $this->specialInstructions;
    }
    /**
     * Special Instructions text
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
     * Delivery Instructions text
     *
     * @return string
     */
    public function getDeliveryInstructions(): string
    {
        return $this->deliveryInstructions;
    }
    /**
     * Delivery Instructions text
     *
     * @param string $deliveryInstructions
     *
     * @return self
     */
    public function setDeliveryInstructions(string $deliveryInstructions): self
    {
        $this->deliveryInstructions = $deliveryInstructions;
        return $this;
    }
}