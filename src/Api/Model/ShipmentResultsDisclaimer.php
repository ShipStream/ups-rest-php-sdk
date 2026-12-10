<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class ShipmentResultsDisclaimer implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Code representing type of Disclaimer.   Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
     *
     * @var string
     */
    public string $code;
    /**
     * Disclaimer description.   This field would be returned only if TaxInformationIndicator is present in a request.
     * 
     * Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
     *
     * @var string
     */
    public string $description;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Code representing type of Disclaimer.   Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * Code representing type of Disclaimer.   Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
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
     * Disclaimer description.   This field would be returned only if TaxInformationIndicator is present in a request.
     *
     * Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Disclaimer description.   This field would be returned only if TaxInformationIndicator is present in a request.
     *
     * Refer to Disclaimer Codes and Messages in the Appendix for various disclaimers that would be possible for a given shipment.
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
}