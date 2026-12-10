<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PickupCancelResponseGWNStatus implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The status code defined by operation system.
     * - 001 = User Triggered
     * - 002 = User Cancelled
     * - 003 = Completed
     * - 004 = Missed
     * - 005 = Not In
     * - 006 = Not Ready
     * - 007 = Closed
     * - 008 = Cancelled By Driver
     * - 999 = Unknown
     *
     * @var string
     */
    public string $code;
    /**
     * Please refer to /PickupPendingStatusResponse/PendingStatus/PickupStatusMessage
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The status code defined by operation system.
     * - 001 = User Triggered
     * - 002 = User Cancelled
     * - 003 = Completed
     * - 004 = Missed
     * - 005 = Not In
     * - 006 = Not Ready
     * - 007 = Closed
     * - 008 = Cancelled By Driver
     * - 999 = Unknown
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The status code defined by operation system.
     * - 001 = User Triggered
     * - 002 = User Cancelled
     * - 003 = Completed
     * - 004 = Missed
     * - 005 = Not In
     * - 006 = Not Ready
     * - 007 = Closed
     * - 008 = Cancelled By Driver
     * - 999 = Unknown
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * Please refer to /PickupPendingStatusResponse/PendingStatus/PickupStatusMessage
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Please refer to /PickupPendingStatusResponse/PendingStatus/PickupStatusMessage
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
}