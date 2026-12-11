<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ContactsForwardAgent implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Company Name or the Individual name of the Forwarding agent.  Applicable for EEI form only.
     *
     * @var string
     */
    public string $companyName;
    /**
     * Tax ID of the Forwarding agent.
     * Valid Values: (Below values are applicable for EEIFilingOption Code =3)
     * 94-308351500
     * 13-168669100
     *   Applicable for EEI form only.
     *
     * @var string
     */
    public string $taxIdentificationNumber;
    /**
     * Address information of the Forwarding agent.  Applicable for EEI form only.
     *
     * @var ForwardAgentAddress
     */
    public ForwardAgentAddress $address;
    public function definedProperties(): array
    {
        return ['companyName' => 'CompanyName', 'taxIdentificationNumber' => 'TaxIdentificationNumber', 'address' => 'Address'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Company Name or the Individual name of the Forwarding agent.  Applicable for EEI form only.
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Company Name or the Individual name of the Forwarding agent.  Applicable for EEI form only.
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
     * Tax ID of the Forwarding agent.
     * Valid Values: (Below values are applicable for EEIFilingOption Code =3)
     * 94-308351500
     * 13-168669100
     *   Applicable for EEI form only.
     *
     * @return string
     */
    public function getTaxIdentificationNumber(): string
    {
        return $this->taxIdentificationNumber;
    }
    /**
     * Tax ID of the Forwarding agent.
     * Valid Values: (Below values are applicable for EEIFilingOption Code =3)
     * 94-308351500
     * 13-168669100
     *   Applicable for EEI form only.
     *
     * @param string $taxIdentificationNumber
     *
     * @return self
     */
    public function setTaxIdentificationNumber(string $taxIdentificationNumber): self
    {
        $this->taxIdentificationNumber = $taxIdentificationNumber;
        return $this;
    }
    /**
     * Address information of the Forwarding agent.  Applicable for EEI form only.
     *
     * @return ForwardAgentAddress
     */
    public function getAddress(): ForwardAgentAddress
    {
        return $this->address;
    }
    /**
     * Address information of the Forwarding agent.  Applicable for EEI form only.
     *
     * @param ForwardAgentAddress $address
     *
     * @return self
     */
    public function setAddress(ForwardAgentAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
}