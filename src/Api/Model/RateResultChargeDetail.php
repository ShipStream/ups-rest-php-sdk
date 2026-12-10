<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class RateResultChargeDetail implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates the general charge type
     * - A = ACCESSORIAL TYPE
     * - B = BASE CHARGE TYPE
     * - S = SURCHARGE TYPE
     *
     * @var string
     */
    public string $chargeCode;
    /**
     * Description of each charge.The possible descriptions are:
     * - BASE CHARGE
     * - EXTENDED AREA SURCHARGE
     * - FUEL SURCHARGE
     * - REMOTE AREA SURCHARGE
     * - RESIDENTIAL SURCHARGE
     * - SATURDAY ON-CALL STOP CHARGE
     *
     * @var string
     */
    public string $chargeDescription;
    /**
     * Monetary value of the charge.
     *
     * @var string
     */
    public string $chargeAmount;
    /**
     * Monetary value of the incented charge. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @var string
     */
    public string $incentedAmount;
    /**
     * Monetary value of the tax if apply.
     *
     * @var string
     */
    public string $taxAmount;
    public function definedProperties(): array
    {
        return ['chargeCode' => 'ChargeCode', 'chargeDescription' => 'ChargeDescription', 'chargeAmount' => 'ChargeAmount', 'incentedAmount' => 'IncentedAmount', 'taxAmount' => 'TaxAmount'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates the general charge type
     * - A = ACCESSORIAL TYPE
     * - B = BASE CHARGE TYPE
     * - S = SURCHARGE TYPE
     *
     * @return string
     */
    public function getChargeCode(): string
    {
        return $this->chargeCode;
    }
    /**
     * Indicates the general charge type
     * - A = ACCESSORIAL TYPE
     * - B = BASE CHARGE TYPE
     * - S = SURCHARGE TYPE
     *
     * @param string $chargeCode
     *
     * @return self
     */
    public function setChargeCode(string $chargeCode): self
    {
        $this->chargeCode = $chargeCode;
        return $this;
    }
    /**
     * Description of each charge.The possible descriptions are:
     * - BASE CHARGE
     * - EXTENDED AREA SURCHARGE
     * - FUEL SURCHARGE
     * - REMOTE AREA SURCHARGE
     * - RESIDENTIAL SURCHARGE
     * - SATURDAY ON-CALL STOP CHARGE
     *
     * @return string
     */
    public function getChargeDescription(): string
    {
        return $this->chargeDescription;
    }
    /**
     * Description of each charge.The possible descriptions are:
     * - BASE CHARGE
     * - EXTENDED AREA SURCHARGE
     * - FUEL SURCHARGE
     * - REMOTE AREA SURCHARGE
     * - RESIDENTIAL SURCHARGE
     * - SATURDAY ON-CALL STOP CHARGE
     *
     * @param string $chargeDescription
     *
     * @return self
     */
    public function setChargeDescription(string $chargeDescription): self
    {
        $this->chargeDescription = $chargeDescription;
        return $this;
    }
    /**
     * Monetary value of the charge.
     *
     * @return string
     */
    public function getChargeAmount(): string
    {
        return $this->chargeAmount;
    }
    /**
     * Monetary value of the charge.
     *
     * @param string $chargeAmount
     *
     * @return self
     */
    public function setChargeAmount(string $chargeAmount): self
    {
        $this->chargeAmount = $chargeAmount;
        return $this;
    }
    /**
     * Monetary value of the incented charge. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @return string
     */
    public function getIncentedAmount(): string
    {
        return $this->incentedAmount;
    }
    /**
     * Monetary value of the incented charge. Only present if 1. UserLevelDiscountIndicator = Y and User Level Promotion is applied to the pickup or 2 .if any incentive rate is applied to the pickup and SubVersion on the request is greater than or equal to 1707.
     *
     * @param string $incentedAmount
     *
     * @return self
     */
    public function setIncentedAmount(string $incentedAmount): self
    {
        $this->incentedAmount = $incentedAmount;
        return $this;
    }
    /**
     * Monetary value of the tax if apply.
     *
     * @return string
     */
    public function getTaxAmount(): string
    {
        return $this->taxAmount;
    }
    /**
     * Monetary value of the tax if apply.
     *
     * @param string $taxAmount
     *
     * @return self
     */
    public function setTaxAmount(string $taxAmount): self
    {
        $this->taxAmount = $taxAmount;
        return $this;
    }
}