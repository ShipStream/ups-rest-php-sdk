<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ContactsUltimateConsignee implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Company Name or the Individual name of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @var string
     */
    public string $companyName;
    /**
     * Address information of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @var UltimateConsigneeAddress
     */
    public UltimateConsigneeAddress $address;
    /**
     * Container for providing UltimateConsignee Type.  Applicable for EEI form only.
     *
     * @var UltimateConsigneeUltimateConsigneeType
     */
    public UltimateConsigneeUltimateConsigneeType $ultimateConsigneeType;
    public function definedProperties(): array
    {
        return ['companyName' => 'CompanyName', 'address' => 'Address', 'ultimateConsigneeType' => 'UltimateConsigneeType'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Company Name or the Individual name of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Company Name or the Individual name of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @param string $companyName
     *
     * @return self
     */
    public function setCompanyName(string $companyName): self
    {
        $this->companyName = $companyName;
        return $this;
    }
    /**
     * Address information of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @return UltimateConsigneeAddress
     */
    public function getAddress(): UltimateConsigneeAddress
    {
        return $this->address;
    }
    /**
     * Address information of the Ultimate consignee.  Applicable for EEI form only.
     *
     * @param UltimateConsigneeAddress $address
     *
     * @return self
     */
    public function setAddress(UltimateConsigneeAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Container for providing UltimateConsignee Type.  Applicable for EEI form only.
     *
     * @return UltimateConsigneeUltimateConsigneeType
     */
    public function getUltimateConsigneeType(): UltimateConsigneeUltimateConsigneeType
    {
        return $this->ultimateConsigneeType;
    }
    /**
     * Container for providing UltimateConsignee Type.  Applicable for EEI form only.
     *
     * @param UltimateConsigneeUltimateConsigneeType $ultimateConsigneeType
     *
     * @return self
     */
    public function setUltimateConsigneeType(UltimateConsigneeUltimateConsigneeType $ultimateConsigneeType): self
    {
        $this->ultimateConsigneeType = $ultimateConsigneeType;
        return $this;
    }
}