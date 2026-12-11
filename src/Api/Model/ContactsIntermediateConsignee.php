<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ContactsIntermediateConsignee implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Company Name or the Individual name of the Intermediate consignee.  Applicable for EEI form only.
     *
     * @var string
     */
    public string $companyName;
    /**
     * Address information of the Intermediate Consignee.  Applicable for EEI form only.
     *
     * @var IntermediateConsigneeAddress
     */
    public IntermediateConsigneeAddress $address;
    public function definedProperties(): array
    {
        return ['companyName' => 'CompanyName', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Company Name or the Individual name of the Intermediate consignee.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Company Name or the Individual name of the Intermediate consignee.  Applicable for EEI form only.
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
     * Address information of the Intermediate Consignee.  Applicable for EEI form only.
     *
     * @return IntermediateConsigneeAddress
     */
    public function getAddress(): IntermediateConsigneeAddress
    {
        return $this->address;
    }
    /**
     * Address information of the Intermediate Consignee.  Applicable for EEI form only.
     *
     * @param IntermediateConsigneeAddress $address
     *
     * @return self
     */
    public function setAddress(IntermediateConsigneeAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}