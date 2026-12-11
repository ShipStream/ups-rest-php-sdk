<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class InternationalFormsEEIFilingOption implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Required for EEI Form.  Applicable for EEI form.
     * Valid values:
     * 1 - Shipper filed,
     * 2 - AES Direct,
     * 3 - UPS filed.
     *
     * @var string
     */
    public string $code;
    /**
     * Email Address where the notification is sent. Valid for UPS filed (option 3), Shipper filed (option 1- A , 1-C)  Applicable for EEI form.
     *
     * @var string
     */
    public string $eMailAddress;
    /**
     * Optional Description of Filing Code.  Applicable for EEI form.
     *
     * @var string
     */
    public string $description;
    /**
     * Indicates the EEI UPS Filed option. (option 3)  Applicable for EEI form.
     *
     * @var EEIFilingOptionUPSFiled
     */
    public EEIFilingOptionUPSFiled $uPSFiled;
    /**
     * Indicates the EEI Shipper Filed option or AES Direct. (Option 1 or 2).  Applicable for EEI form.
     *
     * @var EEIFilingOptionShipperFiled
     */
    public EEIFilingOptionShipperFiled $shipperFiled;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'eMailAddress' => 'EMailAddress', 'description' => 'Description', 'uPSFiled' => 'UPSFiled', 'shipperFiled' => 'ShipperFiled'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Required for EEI Form.  Applicable for EEI form.
     * Valid values:
     * 1 - Shipper filed,
     * 2 - AES Direct,
     * 3 - UPS filed.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Required for EEI Form.  Applicable for EEI form.
     * Valid values:
     * 1 - Shipper filed,
     * 2 - AES Direct,
     * 3 - UPS filed.
     *
     * @param string $code
     *
     * @return self
     */
    public function setCode(string $code): self
    {
        $this->code = $code;
        return $this;
    }
    /**
     * Email Address where the notification is sent. Valid for UPS filed (option 3), Shipper filed (option 1- A , 1-C)  Applicable for EEI form.
     *
     * @return string
     */
    public function getEMailAddress(): string
    {
        return $this->eMailAddress;
    }
    /**
     * Email Address where the notification is sent. Valid for UPS filed (option 3), Shipper filed (option 1- A , 1-C)  Applicable for EEI form.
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
     * Optional Description of Filing Code.  Applicable for EEI form.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Optional Description of Filing Code.  Applicable for EEI form.
     *
     * @param string $description
     *
     * @return self
     */
    public function setDescription(string $description): self
    {
        $this->description = $description;
        return $this;
    }
    /**
     * Indicates the EEI UPS Filed option. (option 3)  Applicable for EEI form.
     *
     * @return EEIFilingOptionUPSFiled
     */
    public function getUPSFiled(): EEIFilingOptionUPSFiled
    {
        return $this->uPSFiled;
    }
    /**
     * Indicates the EEI UPS Filed option. (option 3)  Applicable for EEI form.
     *
     * @param EEIFilingOptionUPSFiled $uPSFiled
     *
     * @return self
     */
    public function setUPSFiled(EEIFilingOptionUPSFiled $uPSFiled): self
    {
        $this->uPSFiled = $uPSFiled;
        return $this;
    }
    /**
     * Indicates the EEI Shipper Filed option or AES Direct. (Option 1 or 2).  Applicable for EEI form.
     *
     * @return EEIFilingOptionShipperFiled
     */
    public function getShipperFiled(): EEIFilingOptionShipperFiled
    {
        return $this->shipperFiled;
    }
    /**
     * Indicates the EEI Shipper Filed option or AES Direct. (Option 1 or 2).  Applicable for EEI form.
     *
     * @param EEIFilingOptionShipperFiled $shipperFiled
     *
     * @return self
     */
    public function setShipperFiled(EEIFilingOptionShipperFiled $shipperFiled): self
    {
        $this->shipperFiled = $shipperFiled;
        return $this;
    }
}