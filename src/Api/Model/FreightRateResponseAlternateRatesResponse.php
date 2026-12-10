<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightRateResponseAlternateRatesResponse implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Container for the type of alternate rate
     *
     * @var AlternateRatesResponseAlternateRateType
     */
    public AlternateRatesResponseAlternateRateType $alternateRateType;
    /**
     * @var list<AlternateRatesResponseRate>
     */
    public array $rate;
    /**
     * FreightDensityRate container.
     *
     * @var AlternateRatesResponseFreightDensityRate
     */
    public AlternateRatesResponseFreightDensityRate $freightDensityRate;
    /**
     * BillableShipmentWeight Container.
     *
     * @var AlternateRatesResponseBillableShipmentWeight
     */
    public AlternateRatesResponseBillableShipmentWeight $billableShipmentWeight;
    /**
     * Time In transit information.
     *
     * @var AlternateRatesResponseTimeInTransit
     */
    public AlternateRatesResponseTimeInTransit $timeInTransit;
    public function definedProperties(): array
    {
        return ['alternateRateType' => 'AlternateRateType', 'rate' => 'Rate', 'freightDensityRate' => 'FreightDensityRate', 'billableShipmentWeight' => 'BillableShipmentWeight', 'timeInTransit' => 'TimeInTransit'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Container for the type of alternate rate
     *
     * @return AlternateRatesResponseAlternateRateType
     */
    public function getAlternateRateType(): AlternateRatesResponseAlternateRateType
    {
        return $this->alternateRateType;
    }
    /**
     * Container for the type of alternate rate
     *
     * @param AlternateRatesResponseAlternateRateType $alternateRateType
     *
     * @return self
     */
    public function setAlternateRateType(AlternateRatesResponseAlternateRateType $alternateRateType): self
    {
        $this->alternateRateType = $alternateRateType;
        return $this;
    }
    /**
     * @return list<AlternateRatesResponseRate>
     */
    public function getRate(): array
    {
        return $this->rate;
    }
    /**
     * @param list<AlternateRatesResponseRate> $rate
     *
     * @return self
     */
    public function setRate(array $rate): self
    {
        $this->rate = $rate;
        return $this;
    }
    /**
     * FreightDensityRate container.
     *
     * @return AlternateRatesResponseFreightDensityRate
     */
    public function getFreightDensityRate(): AlternateRatesResponseFreightDensityRate
    {
        return $this->freightDensityRate;
    }
    /**
     * FreightDensityRate container.
     *
     * @param AlternateRatesResponseFreightDensityRate $freightDensityRate
     *
     * @return self
     */
    public function setFreightDensityRate(AlternateRatesResponseFreightDensityRate $freightDensityRate): self
    {
        $this->freightDensityRate = $freightDensityRate;
        return $this;
    }
    /**
     * BillableShipmentWeight Container.
     *
     * @return AlternateRatesResponseBillableShipmentWeight
     */
    public function getBillableShipmentWeight(): AlternateRatesResponseBillableShipmentWeight
    {
        return $this->billableShipmentWeight;
    }
    /**
     * BillableShipmentWeight Container.
     *
     * @param AlternateRatesResponseBillableShipmentWeight $billableShipmentWeight
     *
     * @return self
     */
    public function setBillableShipmentWeight(AlternateRatesResponseBillableShipmentWeight $billableShipmentWeight): self
    {
        $this->billableShipmentWeight = $billableShipmentWeight;
        return $this;
    }
    /**
     * Time In transit information.
     *
     * @return AlternateRatesResponseTimeInTransit
     */
    public function getTimeInTransit(): AlternateRatesResponseTimeInTransit
    {
        return $this->timeInTransit;
    }
    /**
     * Time In transit information.
     *
     * @param AlternateRatesResponseTimeInTransit $timeInTransit
     *
     * @return self
     */
    public function setTimeInTransit(AlternateRatesResponseTimeInTransit $timeInTransit): self
    {
        $this->timeInTransit = $timeInTransit;
        return $this;
    }
}