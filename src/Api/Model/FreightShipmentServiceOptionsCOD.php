<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightShipmentServiceOptionsCOD implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * CODValue Container.
     *
     * @var CODCODValue
     */
    public CODCODValue $cODValue;
    /**
     * CODPaymentMethod Container.
     *
     * @var CODCODPaymentMethod
     */
    public CODCODPaymentMethod $cODPaymentMethod;
    /**
     * CODBillingOption Container.
     *
     * @var CODCODBillingOption
     */
    public CODCODBillingOption $cODBillingOption;
    /**
     * RemitTo Container.
     *
     * @var CODRemitTo
     */
    public CODRemitTo $remitTo;
    public function definedProperties(): array
    {
        return ['cODValue' => 'CODValue', 'cODPaymentMethod' => 'CODPaymentMethod', 'cODBillingOption' => 'CODBillingOption', 'remitTo' => 'RemitTo'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * CODValue Container.
     *
     * @return CODCODValue
     */
    public function getCODValue(): CODCODValue
    {
        return $this->cODValue;
    }
    /**
     * CODValue Container.
     *
     * @param CODCODValue $cODValue
     *
     * @return self
     */
    public function setCODValue(CODCODValue $cODValue): self
    {
        $this->cODValue = $cODValue;
        return $this;
    }
    /**
     * CODPaymentMethod Container.
     *
     * @return CODCODPaymentMethod
     */
    public function getCODPaymentMethod(): CODCODPaymentMethod
    {
        return $this->cODPaymentMethod;
    }
    /**
     * CODPaymentMethod Container.
     *
     * @param CODCODPaymentMethod $cODPaymentMethod
     *
     * @return self
     */
    public function setCODPaymentMethod(CODCODPaymentMethod $cODPaymentMethod): self
    {
        $this->cODPaymentMethod = $cODPaymentMethod;
        return $this;
    }
    /**
     * CODBillingOption Container.
     *
     * @return CODCODBillingOption
     */
    public function getCODBillingOption(): CODCODBillingOption
    {
        return $this->cODBillingOption;
    }
    /**
     * CODBillingOption Container.
     *
     * @param CODCODBillingOption $cODBillingOption
     *
     * @return self
     */
    public function setCODBillingOption(CODCODBillingOption $cODBillingOption): self
    {
        $this->cODBillingOption = $cODBillingOption;
        return $this;
    }
    /**
     * RemitTo Container.
     *
     * @return CODRemitTo
     */
    public function getRemitTo(): CODRemitTo
    {
        return $this->remitTo;
    }
    /**
     * RemitTo Container.
     *
     * @param CODRemitTo $remitTo
     *
     * @return self
     */
    public function setRemitTo(CODRemitTo $remitTo): self
    {
        $this->remitTo = $remitTo;
        return $this;
    }
}