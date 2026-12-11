<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class PaymentInformationPayer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Payer�s company name
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var FreightShipPayerAddress
     */
    public FreightShipPayerAddress $address;
    /**
     * Payer�s account number.
     * User�s 6 digit UPS account number or 9 digit SCS account number.
     *
     * @var string
     */
    public string $shipperNumber;
    /**
     * Contact name at the payer�s location.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Phone Container.
     *
     * @var PayerPhone
     */
    public PayerPhone $phone;
    /**
     * Payer�s fax number.
     *
     * @var string
     */
    public string $faxNumber;
    /**
     * Payer�s email address.
     *
     * @var string
     */
    public string $eMailAddress;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address', 'shipperNumber' => 'ShipperNumber', 'attentionName' => 'AttentionName', 'phone' => 'Phone', 'faxNumber' => 'FaxNumber', 'eMailAddress' => 'EMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Payer�s company name
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Payer�s company name
     *
     * @param string $name
     *
     * @return self
     */
    public function setName(string $name): self
    {
        $this->name = $name;
        return $this;
    }
    /**
     * Address Container.
     *
     * @return FreightShipPayerAddress
     */
    public function getAddress(): FreightShipPayerAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param FreightShipPayerAddress $address
     *
     * @return self
     */
    public function setAddress(FreightShipPayerAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Payer�s account number.
     * User�s 6 digit UPS account number or 9 digit SCS account number.
     *
     * @return string
     */
    public function getShipperNumber(): string
    {
        return $this->shipperNumber;
    }
    /**
     * Payer�s account number.
     * User�s 6 digit UPS account number or 9 digit SCS account number.
     *
     * @param string $shipperNumber
     *
     * @return self
     */
    public function setShipperNumber(string $shipperNumber): self
    {
        $this->shipperNumber = $shipperNumber;
        return $this;
    }
    /**
     * Contact name at the payer�s location.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the payer�s location.
     *
     * @param string $attentionName
     *
     * @return self
     */
    public function setAttentionName(string $attentionName): self
    {
        $this->attentionName = $attentionName;
        return $this;
    }
    /**
     * Phone Container.
     *
     * @return PayerPhone
     */
    public function getPhone(): PayerPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container.
     *
     * @param PayerPhone $phone
     *
     * @return self
     */
    public function setPhone(PayerPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Payer�s fax number.
     *
     * @return string
     */
    public function getFaxNumber(): string
    {
        return $this->faxNumber;
    }
    /**
     * Payer�s fax number.
     *
     * @param string $faxNumber
     *
     * @return self
     */
    public function setFaxNumber(string $faxNumber): self
    {
        $this->faxNumber = $faxNumber;
        return $this;
    }
    /**
     * Payer�s email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Payer�s email address.
     *
     * @param string $eMailAddress
     *
     * @return self
     */
    public function setEMailAddress(string $eMailAddress): self
    {
        $this->eMailAddress = $eMailAddress;
        return $this;
    }
}