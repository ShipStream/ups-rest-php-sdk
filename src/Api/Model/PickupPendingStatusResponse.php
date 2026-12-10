<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupPendingStatusResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Response Container.
     *
     * @var PickupPendingStatusResponseResponse
     */
    public PickupPendingStatusResponseResponse $response;
    /**
     * @var list<PickupPendingStatusResponsePendingStatus>
     */
    public array $pendingStatus;
    public function definedProperties(): array
    {
        return ['response' => 'Response', 'pendingStatus' => 'PendingStatus'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Response Container.
     *
     * @return PickupPendingStatusResponseResponse
     */
    public function getResponse(): PickupPendingStatusResponseResponse
    {
        return $this->response;
    }
    /**
     * Response Container.
     *
     * @param PickupPendingStatusResponseResponse $response
     *
     * @return self
     */
    public function setResponse(PickupPendingStatusResponseResponse $response): self
    {
        $this->response = $response;
        return $this;
    }
    /**
     * @return list<PickupPendingStatusResponsePendingStatus>
     */
    public function getPendingStatus(): array
    {
        return $this->pendingStatus;
    }
    /**
     * @param list<PickupPendingStatusResponsePendingStatus> $pendingStatus
     *
     * @return self
     */
    public function setPendingStatus(array $pendingStatus): self
    {
        $this->pendingStatus = $pendingStatus;
        return $this;
    }
}