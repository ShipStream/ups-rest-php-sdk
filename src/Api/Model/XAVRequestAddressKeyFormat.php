<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class XAVRequestAddressKeyFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of business, company or person. Ignored if user selects the RegionalRequestIndicator.
     *
     * @var string
     */
    public string $consigneeName;
    /**
     * Name of the building. Ignored if user selects the RegionalRequestIndicator.
     *
     * @var string
     */
    public string $attentionName;
    /**
     * Address line (street number, street name and street type) used for street level information. Additional secondary information (apartment, suite, floor, etc.). Applicable to US and PR only. Ignored if user selects the RegionalRequestIndicator.
     *
     * @var list<string>
     */
    public array $addressLine;
    /**
     * If this node is present the following tags will be ignored:
     * 
     * - Political Division 2
     * - Political Division 1
     * - PostcodePrimaryLow
     * - PostcodeExtendedLow
     * 
     * Valid only for US or PR origins only.  Using this tag for non US/PR origins may cause address format errors.
     * 
     *
     * @var string
     */
    public string $region;
    /**
     * City or Town name.
     *
     * @var string|null
     */
    public ?string $politicalDivision2;
    /**
     * State or Province/Territory name.
     *
     * @var string
     */
    public string $politicalDivision1;
    /**
     * Postal Code.
     *
     * @var string
     */
    public string $postcodePrimaryLow;
    /**
     * 4 digit Postal Code extension. For US use only.
     *
     * @var string|null
     */
    public ?string $postcodeExtendedLow;
    /**
     * Puerto Rico Political Division 3. Only Valid for Puerto Rico.
     *
     * @var string
     */
    public string $urbanization;
    /**
     * Country or Territory Code. For a list of valid values, refer to the Address Validation API Supported Countries or Territories table in the Appendix.
     *
     * @var string
     */
    public string $countryCode;
    public function definedProperties(): array
    {
        return ['consigneeName' => 'ConsigneeName', 'attentionName' => 'AttentionName', 'addressLine' => 'AddressLine', 'region' => 'Region', 'politicalDivision2' => 'PoliticalDivision2', 'politicalDivision1' => 'PoliticalDivision1', 'postcodePrimaryLow' => 'PostcodePrimaryLow', 'postcodeExtendedLow' => 'PostcodeExtendedLow', 'urbanization' => 'Urbanization', 'countryCode' => 'CountryCode'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Name of business, company or person. Ignored if user selects the RegionalRequestIndicator.
     *
     * @return string
     */
    public function getConsigneeName(): string
    {
        return $this->consigneeName;
    }
    /**
     * Name of business, company or person. Ignored if user selects the RegionalRequestIndicator.
     *
     * @param string $consigneeName
     *
     * @return self
     */
    public function setConsigneeName(string $consigneeName): self
    {
        $this->consigneeName = $consigneeName;
        return $this;
    }
    /**
     * Name of the building. Ignored if user selects the RegionalRequestIndicator.
     *
     * @return string
     */
    public function getAttentionName(): string
    {
        return $this->attentionName;
    }
    /**
     * Name of the building. Ignored if user selects the RegionalRequestIndicator.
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
     * Address line (street number, street name and street type) used for street level information. Additional secondary information (apartment, suite, floor, etc.). Applicable to US and PR only. Ignored if user selects the RegionalRequestIndicator.
     *
     * @return list<string>
     */
    public function getAddressLine(): array
    {
        return $this->addressLine;
    }
    /**
     * Address line (street number, street name and street type) used for street level information. Additional secondary information (apartment, suite, floor, etc.). Applicable to US and PR only. Ignored if user selects the RegionalRequestIndicator.
     *
     * @param list<string> $addressLine
     *
     * @return self
     */
    public function setAddressLine(array $addressLine): self
    {
        $this->addressLine = $addressLine;
        return $this;
    }
    /**
     * If this node is present the following tags will be ignored:
     *
     * - Political Division 2
     * - Political Division 1
     * - PostcodePrimaryLow
     * - PostcodeExtendedLow
     *
     * Valid only for US or PR origins only.  Using this tag for non US/PR origins may cause address format errors.
     *
     * @return string
     */
    public function getRegion(): string
    {
        return $this->region;
    }
    /**
     * If this node is present the following tags will be ignored:
     *
     * - Political Division 2
     * - Political Division 1
     * - PostcodePrimaryLow
     * - PostcodeExtendedLow
     *
     * Valid only for US or PR origins only.  Using this tag for non US/PR origins may cause address format errors.
     *
     * @param string $region
     *
     * @return self
     */
    public function setRegion(string $region): self
    {
        $this->region = $region;
        return $this;
    }
    /**
     * City or Town name.
     *
     * @return string|null
     */
    public function getPoliticalDivision2(): ?string
    {
        return $this->politicalDivision2 ?? null;
    }
    /**
     * City or Town name.
     *
     * @param string|null $politicalDivision2
     *
     * @return self
     */
    public function setPoliticalDivision2(?string $politicalDivision2): self
    {
        $this->politicalDivision2 = $politicalDivision2;
        return $this;
    }
    /**
     * State or Province/Territory name.
     *
     * @return string
     */
    public function getPoliticalDivision1(): string
    {
        return $this->politicalDivision1;
    }
    /**
     * State or Province/Territory name.
     *
     * @param string $politicalDivision1
     *
     * @return self
     */
    public function setPoliticalDivision1(string $politicalDivision1): self
    {
        $this->politicalDivision1 = $politicalDivision1;
        return $this;
    }
    /**
     * Postal Code.
     *
     * @return string
     */
    public function getPostcodePrimaryLow(): string
    {
        return $this->postcodePrimaryLow;
    }
    /**
     * Postal Code.
     *
     * @param string $postcodePrimaryLow
     *
     * @return self
     */
    public function setPostcodePrimaryLow(string $postcodePrimaryLow): self
    {
        $this->postcodePrimaryLow = $postcodePrimaryLow;
        return $this;
    }
    /**
     * 4 digit Postal Code extension. For US use only.
     *
     * @return string|null
     */
    public function getPostcodeExtendedLow(): ?string
    {
        return $this->postcodeExtendedLow ?? null;
    }
    /**
     * 4 digit Postal Code extension. For US use only.
     *
     * @param string|null $postcodeExtendedLow
     *
     * @return self
     */
    public function setPostcodeExtendedLow(?string $postcodeExtendedLow): self
    {
        $this->postcodeExtendedLow = $postcodeExtendedLow;
        return $this;
    }
    /**
     * Puerto Rico Political Division 3. Only Valid for Puerto Rico.
     *
     * @return string
     */
    public function getUrbanization(): string
    {
        return $this->urbanization;
    }
    /**
     * Puerto Rico Political Division 3. Only Valid for Puerto Rico.
     *
     * @param string $urbanization
     *
     * @return self
     */
    public function setUrbanization(string $urbanization): self
    {
        $this->urbanization = $urbanization;
        return $this;
    }
    /**
     * Country or Territory Code. For a list of valid values, refer to the Address Validation API Supported Countries or Territories table in the Appendix.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * Country or Territory Code. For a list of valid values, refer to the Address Validation API Supported Countries or Territories table in the Appendix.
     *
     * @param string $countryCode
     *
     * @return self
     */
    public function setCountryCode(string $countryCode): self
    {
        $this->countryCode = $countryCode;
        return $this;
    }
}