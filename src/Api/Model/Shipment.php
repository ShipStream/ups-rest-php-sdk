<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class Shipment implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * inquiryNumber
     *
     * @var string
     */
    public string $inquiryNumber;
    /**
     * @var list<Package>|null
     */
    public ?array $package;
    /**
     * The relationship of the user to the package(s) in the shipment. No value means that the user has no relationship to the package. Note that this check is only done when the request contains the 'Username' and package rights checking is performed. Valid values:<br />'MYC_HOME' - My Choice for Home<br />'MYC_BUS_OUTBOUND' - My Choice for Business Outbound<br />'MYC_BUS_INBOUND' - My Choice for Business Inbound<br />'SHIPPER' - Shipper
     *
     * @var list<string>
     */
    public array $userRelation;
    /**
     * @var list<Warning>|null
     */
    public ?array $warnings;
    public function definedProperties(): array
    {
        return ['inquiryNumber' => 'inquiryNumber', 'package' => 'package', 'userRelation' => 'userRelation', 'warnings' => 'warnings'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * inquiryNumber
     *
     * @return string
     */
    public function getInquiryNumber(): string
    {
        return $this->inquiryNumber;
    }
    /**
     * inquiryNumber
     *
     * @param string $inquiryNumber
     *
     * @return self
     */
    public function setInquiryNumber(string $inquiryNumber): self
    {
        $this->inquiryNumber = $inquiryNumber;
        return $this;
    }
    /**
     * @return list<Package>|null
     */
    public function getPackage(): ?array
    {
        return $this->package ?? null;
    }
    /**
     * @param list<Package>|null $package
     *
     * @return self
     */
    public function setPackage(?array $package): self
    {
        $this->package = $package;
        return $this;
    }
    /**
     * The relationship of the user to the package(s) in the shipment. No value means that the user has no relationship to the package. Note that this check is only done when the request contains the 'Username' and package rights checking is performed. Valid values:<br />'MYC_HOME' - My Choice for Home<br />'MYC_BUS_OUTBOUND' - My Choice for Business Outbound<br />'MYC_BUS_INBOUND' - My Choice for Business Inbound<br />'SHIPPER' - Shipper
     *
     * @return list<string>
     */
    public function getUserRelation(): array
    {
        return $this->userRelation;
    }
    /**
     * The relationship of the user to the package(s) in the shipment. No value means that the user has no relationship to the package. Note that this check is only done when the request contains the 'Username' and package rights checking is performed. Valid values:<br />'MYC_HOME' - My Choice for Home<br />'MYC_BUS_OUTBOUND' - My Choice for Business Outbound<br />'MYC_BUS_INBOUND' - My Choice for Business Inbound<br />'SHIPPER' - Shipper
     *
     * @param list<string> $userRelation
     *
     * @return self
     */
    public function setUserRelation(array $userRelation): self
    {
        $this->userRelation = $userRelation;
        return $this;
    }
    /**
     * @return list<Warning>|null
     */
    public function getWarnings(): ?array
    {
        return $this->warnings ?? null;
    }
    /**
     * @param list<Warning>|null $warnings
     *
     * @return self
     */
    public function setWarnings(?array $warnings): self
    {
        $this->warnings = $warnings;
        return $this;
    }
}