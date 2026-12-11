<?php

namespace ShipStream\Ups\Api\Model;

use ShipStream\Ups\Api\Runtime\AdditionalAndPatternProperties;
use ShipStream\Ups\Api\Runtime\AdditionalPropertiesInterface;
class GenericShipTo implements AdditionalPropertiesInterface
{
    use AdditionalAndPatternProperties;
    /**
     * Location name that the package is shipped to.
     *
     * @var string
     */
    public string $locationID;
    /**
     * Alias of the location where the package is received.
     *
     * @var string
     */
    public string $receivingAddressName;
    /**
     * Bookmark of the package is shifted to.
     *
     * @var string
     */
    public string $bookmark;
    public function definedProperties(): array
    {
        return ['locationID' => 'LocationID', 'receivingAddressName' => 'ReceivingAddressName', 'bookmark' => 'Bookmark'];
    }
    public function isInitialized(string $property): bool
    {
        return array_key_exists($property, get_object_vars($this));
    }
    /**
     * Location name that the package is shipped to.
     *
     * @return string
     */
    public function getLocationID(): string
    {
        return $this->locationID;
    }
    /**
     * Location name that the package is shipped to.
     *
     * @param string $locationID
     *
     * @return self
     */
    public function setLocationID(string $locationID): self
    {
        $this->locationID = $locationID;
        return $this;
    }
    /**
     * Alias of the location where the package is received.
     *
     * @return string
     */
    public function getReceivingAddressName(): string
    {
        return $this->receivingAddressName;
    }
    /**
     * Alias of the location where the package is received.
     *
     * @param string $receivingAddressName
     *
     * @return self
     */
    public function setReceivingAddressName(string $receivingAddressName): self
    {
        $this->receivingAddressName = $receivingAddressName;
        return $this;
    }
    /**
     * Bookmark of the package is shifted to.
     *
     * @return string
     */
    public function getBookmark(): string
    {
        return $this->bookmark;
    }
    /**
     * Bookmark of the package is shifted to.
     *
     * @param string $bookmark
     *
     * @return self
     */
    public function setBookmark(string $bookmark): self
    {
        $this->bookmark = $bookmark;
        return $this;
    }
}