<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class LandedCostRequest implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Specifies the currency of transaction or purchase.
     *
     * @var string
     */
    public string $currencyCode;
    /**
     * Unique transaction ID for the request.
     *
     * @var string
     */
    public string $transID;
    /**
     * An optional flag to indicate that partial landed cost calculations are acceptable to be used by upstream systems.
     * When set to *false*, the system will return an error when at least one commodity in the shipment is invalid (all or none), and no results  will be sent back for that request. When set to *true*, the system will return partial calculations when applicable.
     * 
     * Valid values: true = Partial Landed Cost result will return. false = All or No result will return (default).
     *
     * @var bool
     */
    public bool $allowPartialLandedCostResult;
    /**
     * Version number of the instance that processed this request. This must match the major number of the corresponding ICD version.
     *
     * @var int
     */
    public int $alversion;
    /**
     * Every Landed Cost request must be based on a shipment.
     *
     * @var LandedCostRequestShipment
     */
    public LandedCostRequestShipment $shipment;
    public function definedProperties(): array
    {
        return ['currencyCode' => 'currencyCode', 'transID' => 'transID', 'allowPartialLandedCostResult' => 'allowPartialLandedCostResult', 'alversion' => 'alversion', 'shipment' => 'shipment'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Specifies the currency of transaction or purchase.
     *
     * @return string
     */
    public function getCurrencyCode(): string
    {
        return $this->currencyCode;
    }
    /**
     * Specifies the currency of transaction or purchase.
     *
     * @param string $currencyCode
     *
     * @return self
     */
    public function setCurrencyCode(string $currencyCode): self
    {
        $this->currencyCode = $currencyCode;
        return $this;
    }
    /**
     * Unique transaction ID for the request.
     *
     * @return string
     */
    public function getTransID(): string
    {
        return $this->transID;
    }
    /**
     * Unique transaction ID for the request.
     *
     * @param string $transID
     *
     * @return self
     */
    public function setTransID(string $transID): self
    {
        $this->transID = $transID;
        return $this;
    }
    /**
     * An optional flag to indicate that partial landed cost calculations are acceptable to be used by upstream systems.
     * When set to *false*, the system will return an error when at least one commodity in the shipment is invalid (all or none), and no results  will be sent back for that request. When set to *true*, the system will return partial calculations when applicable.
     *
     * Valid values: true = Partial Landed Cost result will return. false = All or No result will return (default).
     *
     * @return bool
     */
    public function getAllowPartialLandedCostResult(): bool
    {
        return $this->allowPartialLandedCostResult;
    }
    /**
     * An optional flag to indicate that partial landed cost calculations are acceptable to be used by upstream systems.
     * When set to *false*, the system will return an error when at least one commodity in the shipment is invalid (all or none), and no results  will be sent back for that request. When set to *true*, the system will return partial calculations when applicable.
     *
     * Valid values: true = Partial Landed Cost result will return. false = All or No result will return (default).
     *
     * @param bool $allowPartialLandedCostResult
     *
     * @return self
     */
    public function setAllowPartialLandedCostResult(bool $allowPartialLandedCostResult): self
    {
        $this->allowPartialLandedCostResult = $allowPartialLandedCostResult;
        return $this;
    }
    /**
     * Version number of the instance that processed this request. This must match the major number of the corresponding ICD version.
     *
     * @return int
     */
    public function getAlversion(): int
    {
        return $this->alversion;
    }
    /**
     * Version number of the instance that processed this request. This must match the major number of the corresponding ICD version.
     *
     * @param int $alversion
     *
     * @return self
     */
    public function setAlversion(int $alversion): self
    {
        $this->alversion = $alversion;
        return $this;
    }
    /**
     * Every Landed Cost request must be based on a shipment.
     *
     * @return LandedCostRequestShipment
     */
    public function getShipment(): LandedCostRequestShipment
    {
        return $this->shipment;
    }
    /**
     * Every Landed Cost request must be based on a shipment.
     *
     * @param LandedCostRequestShipment $shipment
     *
     * @return self
     */
    public function setShipment(LandedCostRequestShipment $shipment): self
    {
        $this->shipment = $shipment;
        return $this;
    }
}