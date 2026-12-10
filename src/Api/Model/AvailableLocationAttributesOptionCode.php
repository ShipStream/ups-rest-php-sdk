<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class AvailableLocationAttributesOptionCode implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * The valid list of codes and description for Retail Locations or Additional Services or Pro-gram Types that are currently available in the database. This can be obtained by a separate type of request (Request Option 8, 16, 24, 32, 40, 48 and 56).
     *
     * @var string
     */
    public string $code;
    /**
     * Description is only applicable for Program types and Additional Services. It is not provided with Location detail. It is only provided when the request is for All available additional ser-vices or all available Program types. Text will be displayed in the locale requested.
     *
     * @var string
     */
    public string $description;
    /**
     * Name will indicate the name of Location/Retail Location or Additional Services or Program Types depending on the option code. Text will be displayed in the locale requested.
     *
     * @var string
     */
    public string $name;
    /**
     * N/A
     *
     * @var string
     */
    public string $category;
    /**
     * Container to hold information regarding pickup details for each day of the week.
     *
     * @var AvailableLocationAttributesOptionCodeTransportationPickUpSchedule
     */
    public AvailableLocationAttributesOptionCodeTransportationPickUpSchedule $transportationPickUpSchedule;
    public function definedProperties(): array
    {
        return ['code' => 'Code', 'description' => 'Description', 'name' => 'Name', 'category' => 'Category', 'transportationPickUpSchedule' => 'TransportationPickUpSchedule'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * The valid list of codes and description for Retail Locations or Additional Services or Pro-gram Types that are currently available in the database. This can be obtained by a separate type of request (Request Option 8, 16, 24, 32, 40, 48 and 56).
     *
     * @return string
     */
    public function getCode(): string
    {
        return $this->code;
    }
    /**
     * The valid list of codes and description for Retail Locations or Additional Services or Pro-gram Types that are currently available in the database. This can be obtained by a separate type of request (Request Option 8, 16, 24, 32, 40, 48 and 56).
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
     * Description is only applicable for Program types and Additional Services. It is not provided with Location detail. It is only provided when the request is for All available additional ser-vices or all available Program types. Text will be displayed in the locale requested.
     *
     * @return string
     */
    public function getDescription(): string
    {
        return $this->description;
    }
    /**
     * Description is only applicable for Program types and Additional Services. It is not provided with Location detail. It is only provided when the request is for All available additional ser-vices or all available Program types. Text will be displayed in the locale requested.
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
     * Name will indicate the name of Location/Retail Location or Additional Services or Program Types depending on the option code. Text will be displayed in the locale requested.
     *
     * @return string
     */
    public function getName(): string
    {
        return $this->name;
    }
    /**
     * Name will indicate the name of Location/Retail Location or Additional Services or Program Types depending on the option code. Text will be displayed in the locale requested.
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
     * N/A
     *
     * @return string
     */
    public function getCategory(): string
    {
        return $this->category;
    }
    /**
     * N/A
     *
     * @param string $category
     *
     * @return self
     */
    public function setCategory(string $category): self
    {
        $this->category = $category;
        return $this;
    }
    /**
     * Container to hold information regarding pickup details for each day of the week.
     *
     * @return AvailableLocationAttributesOptionCodeTransportationPickUpSchedule
     */
    public function getTransportationPickUpSchedule(): AvailableLocationAttributesOptionCodeTransportationPickUpSchedule
    {
        return $this->transportationPickUpSchedule;
    }
    /**
     * Container to hold information regarding pickup details for each day of the week.
     *
     * @param AvailableLocationAttributesOptionCodeTransportationPickUpSchedule $transportationPickUpSchedule
     *
     * @return self
     */
    public function setTransportationPickUpSchedule(AvailableLocationAttributesOptionCodeTransportationPickUpSchedule $transportationPickUpSchedule): self
    {
        $this->transportationPickUpSchedule = $transportationPickUpSchedule;
        return $this;
    }
}