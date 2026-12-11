<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CODRemitTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The payee company name for the COD charges.
     *
     * @var string
     */
    public string $name;
    /**
     * Address Container.
     *
     * @var FreightShipRemitToAddress
     */
    public FreightShipRemitToAddress $address;
    /**
     * Payee contact name for the COD charges.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Phone Container.
     *
     * @var RemitToPhone
     */
    public RemitToPhone $phone;
    /**
     * Payee fax number for the COD charges.
     *
     * @var string
     */
    public string $faxNumber;
    /**
     * Payee email address for the COD charges.
     *
     * @var string
     */
    public string $eMailAddress;
    public function definedProperties(): array
    {
        return ['name' => 'Name', 'address' => 'Address', 'attentionName' => 'AttentionName', 'phone' => 'Phone', 'faxNumber' => 'FaxNumber', 'eMailAddress' => 'EMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The payee company name for the COD charges.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * The payee company name for the COD charges.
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
     * @return FreightShipRemitToAddress
     */
    public function getAddress(): FreightShipRemitToAddress
    {
        return $this->address;
    }
    /**
     * Address Container.
     *
     * @param FreightShipRemitToAddress $address
     *
     * @return self
     */
    public function setAddress(FreightShipRemitToAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Payee contact name for the COD charges.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Payee contact name for the COD charges.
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
     * @return RemitToPhone
     */
    public function getPhone(): RemitToPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container.
     *
     * @param RemitToPhone $phone
     *
     * @return self
     */
    public function setPhone(RemitToPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Payee fax number for the COD charges.
     *
     * @return string
     */
    public function getFaxNumber(): string
    {
        return $this->faxNumber;
    }
    /**
     * Payee fax number for the COD charges.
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
     * Payee email address for the COD charges.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Payee email address for the COD charges.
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