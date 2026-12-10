<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PushToImageRepositoryRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Paperless Document API PushToImageRepository request criteria components.
     *
     * @var PushToImageRepositoryRequestRequest
     */
    public PushToImageRepositoryRequestRequest $request;
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * The container for DocumentID(s).
     *
     * @var PushToImageRepositoryRequestFormsHistoryDocumentID
     */
    public PushToImageRepositoryRequestFormsHistoryDocumentID $formsHistoryDocumentID;
    /**
     * FormsGroupID would be required in Push Request if user needs to update uploaded DocumentID(s) in Forms History.
     *
     * @var string
     */
    public string $formsGroupID;
    /**
     * Shipment Identifier is required for this request.
     *
     * @var string
     */
    public string $shipmentIdentifier;
    /**
     * The date and time of the processed shipment. Required only for small package shipments. The valid format is yyyy-MM-dd-HH.mm.ss
     *
     * @var string
     */
    public string $shipmentDateAndTime;
    /**
     * Valid values are: 1 = small package, 2 = freight.
     *
     * @var string
     */
    public string $shipmentType;
    /**
     * PRQ Confirmation being specified by client. Required for freight shipments.
     *
     * @var string
     */
    public string $pRQConfirmationNumber;
    /**
     * UPS Tracking Number associated with this shipment. Required only for small package shipment.
     *
     * @var list<string>
     */
    public array $trackingNumber;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'shipperNumber' => 'ShipperNumber', 'formsHistoryDocumentID' => 'FormsHistoryDocumentID', 'formsGroupID' => 'FormsGroupID', 'shipmentIdentifier' => 'ShipmentIdentifier', 'shipmentDateAndTime' => 'ShipmentDateAndTime', 'shipmentType' => 'ShipmentType', 'pRQConfirmationNumber' => 'PRQConfirmationNumber', 'trackingNumber' => 'TrackingNumber'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Paperless Document API PushToImageRepository request criteria components.
     *
     * @return PushToImageRepositoryRequestRequest
     */
    public function getRequest(): PushToImageRepositoryRequestRequest
    {
        return $this->request;
    }
    /**
     * Contains Paperless Document API PushToImageRepository request criteria components.
     *
     * @param PushToImageRepositoryRequestRequest $request
     *
     * @return self
     */
    public function setRequest(PushToImageRepositoryRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * The Shipper's UPS Account Number.  Your UPS Account Number must have 'Upload Forms Created Offline' enabled to use this webservice.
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
     * The container for DocumentID(s).
     *
     * @return PushToImageRepositoryRequestFormsHistoryDocumentID
     */
    public function getFormsHistoryDocumentID(): PushToImageRepositoryRequestFormsHistoryDocumentID
    {
        return $this->formsHistoryDocumentID;
    }
    /**
     * The container for DocumentID(s).
     *
     * @param PushToImageRepositoryRequestFormsHistoryDocumentID $formsHistoryDocumentID
     *
     * @return self
     */
    public function setFormsHistoryDocumentID(PushToImageRepositoryRequestFormsHistoryDocumentID $formsHistoryDocumentID): self
    {
        $this->formsHistoryDocumentID = $formsHistoryDocumentID;
        return $this;
    }
    /**
     * FormsGroupID would be required in Push Request if user needs to update uploaded DocumentID(s) in Forms History.
     *
     * @return string
     */
    public function getFormsGroupID(): string
    {
        return $this->formsGroupID;
    }
    /**
     * FormsGroupID would be required in Push Request if user needs to update uploaded DocumentID(s) in Forms History.
     *
     * @param string $formsGroupID
     *
     * @return self
     */
    public function setFormsGroupID(string $formsGroupID): self
    {
        $this->formsGroupID = $formsGroupID;
        return $this;
    }
    /**
     * Shipment Identifier is required for this request.
     *
     * @return string
     */
    public function getShipmentIdentifier(): string
    {
        return $this->shipmentIdentifier;
    }
    /**
     * Shipment Identifier is required for this request.
     *
     * @param string $shipmentIdentifier
     *
     * @return self
     */
    public function setShipmentIdentifier(string $shipmentIdentifier): self
    {
        $this->shipmentIdentifier = $shipmentIdentifier;
        return $this;
    }
    /**
     * The date and time of the processed shipment. Required only for small package shipments. The valid format is yyyy-MM-dd-HH.mm.ss
     *
     * @return string
     */
    public function getShipmentDateAndTime(): string
    {
        return $this->shipmentDateAndTime;
    }
    /**
     * The date and time of the processed shipment. Required only for small package shipments. The valid format is yyyy-MM-dd-HH.mm.ss
     *
     * @param string $shipmentDateAndTime
     *
     * @return self
     */
    public function setShipmentDateAndTime(string $shipmentDateAndTime): self
    {
        $this->shipmentDateAndTime = $shipmentDateAndTime;
        return $this;
    }
    /**
     * Valid values are: 1 = small package, 2 = freight.
     *
     * @return string
     */
    public function getShipmentType(): string
    {
        return $this->shipmentType;
    }
    /**
     * Valid values are: 1 = small package, 2 = freight.
     *
     * @param string $shipmentType
     *
     * @return self
     */
    public function setShipmentType(string $shipmentType): self
    {
        $this->shipmentType = $shipmentType;
        return $this;
    }
    /**
     * PRQ Confirmation being specified by client. Required for freight shipments.
     *
     * @return string
     */
    public function getPRQConfirmationNumber(): string
    {
        return $this->pRQConfirmationNumber;
    }
    /**
     * PRQ Confirmation being specified by client. Required for freight shipments.
     *
     * @param string $pRQConfirmationNumber
     *
     * @return self
     */
    public function setPRQConfirmationNumber(string $pRQConfirmationNumber): self
    {
        $this->pRQConfirmationNumber = $pRQConfirmationNumber;
        return $this;
    }
    /**
     * UPS Tracking Number associated with this shipment. Required only for small package shipment.
     *
     * @return list<string>
     */
    public function getTrackingNumber(): array
    {
        return $this->trackingNumber;
    }
    /**
     * UPS Tracking Number associated with this shipment. Required only for small package shipment.
     *
     * @param list<string> $trackingNumber
     *
     * @return self
     */
    public function setTrackingNumber(array $trackingNumber): self
    {
        $this->trackingNumber = $trackingNumber;
        return $this;
    }
}