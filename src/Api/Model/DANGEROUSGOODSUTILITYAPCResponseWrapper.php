<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class DANGEROUSGOODSUTILITYAPCResponseWrapper implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Dangerous Goods Utility Response container for Acceptance Audit Pre-check.
     *
     * @var AcceptanceAuditPreCheckResponse
     */
    public AcceptanceAuditPreCheckResponse $acceptanceAuditPreCheckResponse;
    public function definedProperties(): array
    {
        return ['acceptanceAuditPreCheckResponse' => 'AcceptanceAuditPreCheckResponse'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Dangerous Goods Utility Response container for Acceptance Audit Pre-check.
     *
     * @return AcceptanceAuditPreCheckResponse
     */
    public function getAcceptanceAuditPreCheckResponse(): AcceptanceAuditPreCheckResponse
    {
        return $this->acceptanceAuditPreCheckResponse;
    }
    /**
     * Dangerous Goods Utility Response container for Acceptance Audit Pre-check.
     *
     * @param AcceptanceAuditPreCheckResponse $acceptanceAuditPreCheckResponse
     *
     * @return self
     */
    public function setAcceptanceAuditPreCheckResponse(AcceptanceAuditPreCheckResponse $acceptanceAuditPreCheckResponse): self
    {
        $this->acceptanceAuditPreCheckResponse = $acceptanceAuditPreCheckResponse;
        return $this;
    }
}