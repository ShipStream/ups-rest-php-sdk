<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class VoidShipmentResponseSummaryResult implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the status of the Summary Result
     *
     * @var SummaryResultStatus
     */
    public SummaryResultStatus $status;
    public function definedProperties(): array
    {
        return ['status' => 'Status'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for the status of the Summary Result
     *
     * @return SummaryResultStatus
     */
    public function getStatus(): SummaryResultStatus
    {
        return $this->status;
    }
    /**
     * Container for the status of the Summary Result
     *
     * @param SummaryResultStatus $status
     *
     * @return self
     */
    public function setStatus(SummaryResultStatus $status): self
    {
        $this->status = $status;
        return $this;
    }
}