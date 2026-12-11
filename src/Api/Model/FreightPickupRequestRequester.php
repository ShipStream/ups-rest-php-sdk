<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class FreightPickupRequestRequester implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Indicates whether the requester is Consignee, Third Party, Shipper, other.
     *
     * @var string
     */
    public string $thirdPartyIndicator;
    /**
     * Requesters name.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Requesters email address.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Requesters company name.
     *
     * @var string
     */
    public string $name;
    /**
     * Phone Container
     *
     * @var RequesterPhone
     */
    public RequesterPhone $phone;
    public function definedProperties(): array
    {
        return ['thirdPartyIndicator' => 'ThirdPartyIndicator', 'attentionName' => 'AttentionName', 'eMailAddress' => 'EMailAddress', 'name' => 'Name', 'phone' => 'Phone'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Indicates whether the requester is Consignee, Third Party, Shipper, other.
     *
     * @return string
     */
    public function getThirdPartyIndicator(): string
    {
        return $this->thirdPartyIndicator;
    }
    /**
     * Indicates whether the requester is Consignee, Third Party, Shipper, other.
     *
     * @param string $thirdPartyIndicator
     *
     * @return self
     */
    public function setThirdPartyIndicator(string $thirdPartyIndicator): self
    {
        $this->thirdPartyIndicator = $thirdPartyIndicator;
        return $this;
    }
    /**
     * Requesters name.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Requesters name.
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
     * Requesters email address.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Requesters email address.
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
    /**
     * Requesters company name.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Requesters company name.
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
     * Phone Container
     *
     * @return RequesterPhone
     */
    public function getPhone(): RequesterPhone
    {
        return $this->phone;
    }
    /**
     * Phone Container
     *
     * @param RequesterPhone $phone
     *
     * @return self
     */
    public function setPhone(RequesterPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
}