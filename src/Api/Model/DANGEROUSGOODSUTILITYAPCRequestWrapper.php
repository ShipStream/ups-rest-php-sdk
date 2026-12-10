<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DANGEROUSGOODSUTILITYAPCRequestWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dangerous Goods Utility Request container for Acceptance Audit Pre-check.
     *
     * @var AcceptanceAuditPreCheckRequest
     */
    public AcceptanceAuditPreCheckRequest $acceptanceAuditPreCheckRequest;
    public function definedProperties(): array
    {
        return ['acceptanceAuditPreCheckRequest' => 'AcceptanceAuditPreCheckRequest'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dangerous Goods Utility Request container for Acceptance Audit Pre-check.
     *
     * @return AcceptanceAuditPreCheckRequest
     */
    public function getAcceptanceAuditPreCheckRequest(): AcceptanceAuditPreCheckRequest
    {
        return $this->acceptanceAuditPreCheckRequest;
    }
    /**
     * Dangerous Goods Utility Request container for Acceptance Audit Pre-check.
     *
     * @param AcceptanceAuditPreCheckRequest $acceptanceAuditPreCheckRequest
     *
     * @return self
     */
    public function setAcceptanceAuditPreCheckRequest(AcceptanceAuditPreCheckRequest $acceptanceAuditPreCheckRequest): self
    {
        $this->acceptanceAuditPreCheckRequest = $acceptanceAuditPreCheckRequest;
        return $this;
    }
}