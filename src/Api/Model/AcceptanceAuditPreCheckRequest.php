<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AcceptanceAuditPreCheckRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Contains Dangerous Goods Utility Acceptance Audit Pre-check request criteria elements.
     *
     * @var AcceptanceAuditPreCheckRequestRequest
     */
    public AcceptanceAuditPreCheckRequestRequest $request;
    /**
     * The time that the request was made from the originating system. UTC time down to milliseconds.
     * Example: 2016-07-14T12:01:33.999
     *
     * @var string
     */
    public string $originRecordTransactionTimestamp;
    /**
     * Contains shipment information.
     *
     * @var AcceptanceAuditPreCheckRequestShipment
     */
    public AcceptanceAuditPreCheckRequestShipment $shipment;
    public function definedProperties(): array
    {
        return ['request' => 'Request', 'originRecordTransactionTimestamp' => 'OriginRecordTransactionTimestamp', 'shipment' => 'Shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Contains Dangerous Goods Utility Acceptance Audit Pre-check request criteria elements.
     *
     * @return AcceptanceAuditPreCheckRequestRequest
     */
    public function getRequest(): AcceptanceAuditPreCheckRequestRequest
    {
        return $this->request;
    }
    /**
     * Contains Dangerous Goods Utility Acceptance Audit Pre-check request criteria elements.
     *
     * @param AcceptanceAuditPreCheckRequestRequest $request
     *
     * @return self
     */
    public function setRequest(AcceptanceAuditPreCheckRequestRequest $request): self
    {
        $this->request = $request;
        return $this;
    }
    /**
     * The time that the request was made from the originating system. UTC time down to milliseconds.
     * Example: 2016-07-14T12:01:33.999
     *
     * @return string
     */
    public function getOriginRecordTransactionTimestamp(): string
    {
        return $this->originRecordTransactionTimestamp;
    }
    /**
     * The time that the request was made from the originating system. UTC time down to milliseconds.
     * Example: 2016-07-14T12:01:33.999
     *
     * @param string $originRecordTransactionTimestamp
     *
     * @return self
     */
    public function setOriginRecordTransactionTimestamp(string $originRecordTransactionTimestamp): self
    {
        $this->originRecordTransactionTimestamp = $originRecordTransactionTimestamp;
        return $this;
    }
    /**
     * Contains shipment information.
     *
     * @return AcceptanceAuditPreCheckRequestShipment
     */
    public function getShipment(): AcceptanceAuditPreCheckRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Contains shipment information.
     *
     * @param AcceptanceAuditPreCheckRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(AcceptanceAuditPreCheckRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}