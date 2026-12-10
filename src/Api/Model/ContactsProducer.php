<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ContactsProducer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The text associated with the code will be printed in the producer section instead of producer contact information.
     * Use attached List if more than one producer's good is included on the Certificate, attach a list of additional producers, including the legal name, address (including country or territory), and legal tax identification number, cross-referenced to the goods described in the Description of Goods field.  Applies to NAFTA CO.
     * Valid values:
     * 01 - AVAILABLE TO CUSTOMS UPON REQUEST
     * 02 - SAME AS EXPORTER
     * 03 - ATTACHED LIST
     * 04 - UNKNOWN
     *
     * @var string
     */
    public string $option;
    /**
     * Company Name or the Individual name of the Producer.  Applies to NAFTA CO.  Only applicable when producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
     *
     * @var string
     */
    public string $companyName;
    /**
     * Tax ID of the Producer.  Applies to NAFTA CO. Only applicable when producer option is empty or not present
     *
     * @var string
     */
    public string $taxIdentificationNumber;
    /**
     * Address information of the Producer.  Applies to NAFTA CO. Only applicable if producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
     *
     * @var ProducerAddress
     */
    public ProducerAddress $address;
    /**
     * Contact name at the Producer location.  Applies to NAFTA CO.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Phone number information of Producer.  Applies to NAFTA CO.
     *
     * @var ProducerPhone
     */
    public ProducerPhone $phone;
    /**
     * Producer email address.  Applies to NAFTA CO.
     *
     * @var string
     */
    public string $eMailAddress;
    public function definedProperties(): array
    {
        return ['option' => 'Option', 'companyName' => 'CompanyName', 'taxIdentificationNumber' => 'TaxIdentificationNumber', 'address' => 'Address', 'attentionName' => 'AttentionName', 'phone' => 'Phone', 'eMailAddress' => 'EMailAddress'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The text associated with the code will be printed in the producer section instead of producer contact information.
     * Use attached List if more than one producer's good is included on the Certificate, attach a list of additional producers, including the legal name, address (including country or territory), and legal tax identification number, cross-referenced to the goods described in the Description of Goods field.  Applies to NAFTA CO.
     * Valid values:
     * 01 - AVAILABLE TO CUSTOMS UPON REQUEST
     * 02 - SAME AS EXPORTER
     * 03 - ATTACHED LIST
     * 04 - UNKNOWN
     *
     * @return string
     */
    public function getOption(): string
    {
        return $this->option;
    }
    /**
     * The text associated with the code will be printed in the producer section instead of producer contact information.
     * Use attached List if more than one producer's good is included on the Certificate, attach a list of additional producers, including the legal name, address (including country or territory), and legal tax identification number, cross-referenced to the goods described in the Description of Goods field.  Applies to NAFTA CO.
     * Valid values:
     * 01 - AVAILABLE TO CUSTOMS UPON REQUEST
     * 02 - SAME AS EXPORTER
     * 03 - ATTACHED LIST
     * 04 - UNKNOWN
     *
     * @param string $option
     *
     * @return self
     */
    public function setOption(string $option): self
    {
        $this->option = $option;
        return $this;
    }
    /**
     * Company Name or the Individual name of the Producer.  Applies to NAFTA CO.  Only applicable when producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
     *
     * @return string
     */
    public function getCompanyName(): string
    {
        return $this->companyName;
    }
    /**
     * Company Name or the Individual name of the Producer.  Applies to NAFTA CO.  Only applicable when producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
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
     * Tax ID of the Producer.  Applies to NAFTA CO. Only applicable when producer option is empty or not present
     *
     * @return string
     */
    public function getTaxIdentificationNumber(): string
    {
        return $this->taxIdentificationNumber;
    }
    /**
     * Tax ID of the Producer.  Applies to NAFTA CO. Only applicable when producer option is empty or not present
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
     * Address information of the Producer.  Applies to NAFTA CO. Only applicable if producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
     *
     * @return ProducerAddress
     */
    public function getAddress(): ProducerAddress
    {
        return $this->address;
    }
    /**
     * Address information of the Producer.  Applies to NAFTA CO. Only applicable if producer option is empty or not present. Conditionally required for: NAFTA CO, when Producer option is not specified.
     *
     * @param ProducerAddress $address
     *
     * @return self
     */
    public function setAddress(ProducerAddress $address): self
    {
        $this->address = $address;
        return $this;
    }
    /**
     * Contact name at the Producer location.  Applies to NAFTA CO.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Contact name at the Producer location.  Applies to NAFTA CO.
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
     * Phone number information of Producer.  Applies to NAFTA CO.
     *
     * @return ProducerPhone
     */
    public function getPhone(): ProducerPhone
    {
        return $this->phone;
    }
    /**
     * Phone number information of Producer.  Applies to NAFTA CO.
     *
     * @param ProducerPhone $phone
     *
     * @return self
     */
    public function setPhone(ProducerPhone $phone): self
    {
        $this->phone = $phone;
        return $this;
    }
    /**
     * Producer email address.  Applies to NAFTA CO.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Producer email address.  Applies to NAFTA CO.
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