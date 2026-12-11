<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class CandidateAddressKeyFormat implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Name of business, company or person. Not returned if user selects the RegionalRequestIndicator.
     *
     * @var string|null
     */
    public ?string $consigneeName;
    /**
     * Name of building. Not returned if user selects the RegionalRequestIndicator.
     *
     * @var string|null
     */
    public ?string $attentionName;
    /**
     * Address line (street number, street name and street type, and political division 1, political division 2 and postal code) used for street level information. Additional secondary information (apartment, suite, floor, etc.) Applicable to US and PR only.  Not returned if user selects the RegionalRequestIndicator.
     *
     * @var list<string>|null
     */
    public ?array $addressLine;
    /**
     * Single entry containing in this order  Political Division 2, Political Division 1 and Post Code Primary Low and/or PostcodeExtendedLow.
     *
     * @var string|null
     */
    public ?string $region;
    /**
     * City or Town name.
     *
     * @var string|null
     */
    public ?string $politicalDivision2;
    /**
     * State/Province.  Returned if the location is within a State/Province/Territory. For International: returned if user enters valid Country or Territory Code, and City/postal code and it has a match.  For Domestic addresses, the value must be a valid 2-character value (per US Mail standards).  For International the full State or Province name will be returned.
     *
     * @var string|null
     */
    public ?string $politicalDivision1;
    /**
     * Low-end Postal Code. Returned for countries or territories with Postal Codes. May be alphanumeric.
     *
     * @var string|null
     */
    public ?string $postcodePrimaryLow;
    /**
     * Low-end extended postal code in a range. Example in quotes: Postal Code 30076-'1234'.  Only returned in candidate list. May be alphanumeric
     *
     * @var string|null
     */
    public ?string $postcodeExtendedLow;
    /**
     * Puerto Rico Political Division 3. Only Valid for Puerto Rico.
     *
     * @var string|null
     */
    public ?string $urbanization;
    /**
     * A country or territory code. Required to be returned.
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
     * Name of business, company or person. Not returned if user selects the RegionalRequestIndicator.
     *
     * @return string|null
     */
    public function getConsigneeName(): ?string
    {
        return $this->consigneeName ?? null;
    }
    /**
     * Name of business, company or person. Not returned if user selects the RegionalRequestIndicator.
     *
     * @param string|null $consigneeName
     *
     * @return self
     */
    public function setConsigneeName(?string $consigneeName): self
    {
        $this->consigneeName = $consigneeName;
        return $this;
    }
    /**
     * Name of building. Not returned if user selects the RegionalRequestIndicator.
     *
     * @return string|null
     */
    public function getAttentionName(): ?string
    {
        return $this->attentionName ?? null;
    }
    /**
     * Name of building. Not returned if user selects the RegionalRequestIndicator.
     *
     * @param string|null $attentionName
     *
     * @return self
     */
    public function setAttentionName(?string $attentionName): self
    {
        $this->attentionName = $attentionName;
        return $this;
    }
    /**
     * Address line (street number, street name and street type, and political division 1, political division 2 and postal code) used for street level information. Additional secondary information (apartment, suite, floor, etc.) Applicable to US and PR only.  Not returned if user selects the RegionalRequestIndicator.
     *
     * @return list<string>|null
     */
    public function getAddressLine(): ?array
    {
        return $this->addressLine ?? null;
    }
    /**
     * Address line (street number, street name and street type, and political division 1, political division 2 and postal code) used for street level information. Additional secondary information (apartment, suite, floor, etc.) Applicable to US and PR only.  Not returned if user selects the RegionalRequestIndicator.
     *
     * @param list<string>|null $addressLine
     *
     * @return self
     */
    public function setAddressLine(?array $addressLine): self
    {
        $this->addressLine = $addressLine;
        return $this;
    }
    /**
     * Single entry containing in this order  Political Division 2, Political Division 1 and Post Code Primary Low and/or PostcodeExtendedLow.
     *
     * @return string|null
     */
    public function getRegion(): ?string
    {
        return $this->region ?? null;
    }
    /**
     * Single entry containing in this order  Political Division 2, Political Division 1 and Post Code Primary Low and/or PostcodeExtendedLow.
     *
     * @param string|null $region
     *
     * @return self
     */
    public function setRegion(?string $region): self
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
     * State/Province.  Returned if the location is within a State/Province/Territory. For International: returned if user enters valid Country or Territory Code, and City/postal code and it has a match.  For Domestic addresses, the value must be a valid 2-character value (per US Mail standards).  For International the full State or Province name will be returned.
     *
     * @return string|null
     */
    public function getPoliticalDivision1(): ?string
    {
        return $this->politicalDivision1 ?? null;
    }
    /**
     * State/Province.  Returned if the location is within a State/Province/Territory. For International: returned if user enters valid Country or Territory Code, and City/postal code and it has a match.  For Domestic addresses, the value must be a valid 2-character value (per US Mail standards).  For International the full State or Province name will be returned.
     *
     * @param string|null $politicalDivision1
     *
     * @return self
     */
    public function setPoliticalDivision1(?string $politicalDivision1): self
    {
        $this->politicalDivision1 = $politicalDivision1;
        return $this;
    }
    /**
     * Low-end Postal Code. Returned for countries or territories with Postal Codes. May be alphanumeric.
     *
     * @return string|null
     */
    public function getPostcodePrimaryLow(): ?string
    {
        return $this->postcodePrimaryLow ?? null;
    }
    /**
     * Low-end Postal Code. Returned for countries or territories with Postal Codes. May be alphanumeric.
     *
     * @param string|null $postcodePrimaryLow
     *
     * @return self
     */
    public function setPostcodePrimaryLow(?string $postcodePrimaryLow): self
    {
        $this->postcodePrimaryLow = $postcodePrimaryLow;
        return $this;
    }
    /**
     * Low-end extended postal code in a range. Example in quotes: Postal Code 30076-'1234'.  Only returned in candidate list. May be alphanumeric
     *
     * @return string|null
     */
    public function getPostcodeExtendedLow(): ?string
    {
        return $this->postcodeExtendedLow ?? null;
    }
    /**
     * Low-end extended postal code in a range. Example in quotes: Postal Code 30076-'1234'.  Only returned in candidate list. May be alphanumeric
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
     * @return string|null
     */
    public function getUrbanization(): ?string
    {
        return $this->urbanization ?? null;
    }
    /**
     * Puerto Rico Political Division 3. Only Valid for Puerto Rico.
     *
     * @param string|null $urbanization
     *
     * @return self
     */
    public function setUrbanization(?string $urbanization): self
    {
        $this->urbanization = $urbanization;
        return $this;
    }
    /**
     * A country or territory code. Required to be returned.
     *
     * @return string
     */
    public function getCountryCode(): string
    {
        return $this->countryCode;
    }
    /**
     * A country or territory code. Required to be returned.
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